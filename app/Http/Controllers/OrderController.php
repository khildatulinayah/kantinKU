<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\MenuVariant;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (method_exists($user, 'isPenjual') && $user->isPenjual()) {
            $orders = Order::with(['user', 'orderItems.menu'])
                ->whereHas('orderItems.menu', function($query) use ($user) {
                    $query->where('warung_id', $user->warung->id ?? 0);
                })
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $orders = Order::with(['orderItems.menu'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];

        // Support two cart formats:
        // legacy: cart = [menuId => {...}]
        // new API: cart = ['items' => [itemKey => {...}]]
        if (isset($cart['items']) && is_array($cart['items'])) {
            $cartItems = $cart['items'];
        } elseif (is_array($cart)) {
            $cartItems = $cart;
        }

        $menuIds = [];
        foreach ($cartItems as $item) {
            if (isset($item['menu_id'])) {
                $menuIds[] = $item['menu_id'];
            }
        }

        $menus = Menu::with('category')
            ->whereIn('id', $menuIds)
            ->get();

        return view('orders.create', compact('menus', 'cart', 'cartItems'));
    }

    public function store(Request $request, OrderService $orderService)
    {
        $cart = session()->get('cart', []);
        $hasItems = (isset($cart['items']) && count($cart['items']) > 0)
            || (is_array($cart) && count($cart) > 0 && !isset($cart['items']));

        if (! $hasItems) {
            return redirect()->route('menus.index')
                ->with('error', 'Keranjang belanja kosong!');
        }

        try {
            if (isset($cart['items']) && is_array($cart['items'])) {
                $order = $orderService->createOrderFromCart([
                    'notes' => $request->notes,
                    'payment_method' => 'cash'
                ]);
            } else {
                DB::beginTransaction();
                try {
                    $normalizedCart = $cart;
                    if (isset($cart['items']) && is_array($cart['items'])) {
                        $normalizedCart = [];
                        foreach ($cart['items'] as $item) {
                            $menuId = $item['menu_id'];
                            $normalizedCart[$menuId] = [
                                'price' => $item['unit_price'] ?? ($item['menu_price'] ?? 0),
                                'quantity' => $item['quantity'] ?? 0,
                                'notes' => $item['notes'] ?? null,
                                'variants' => [],
                                'stock' => 0,
                                'warung_name' => null,
                                'image' => null,
                            ];
                        }
                    }

                    $totalPrice = 0;
                    foreach ($normalizedCart as $menuId => $item) {
                        $totalPrice += ($item['price'] ?? 0) * ($item['quantity'] ?? 0);
                    }

                    $order = Order::create([
                        'user_id' => Auth::id(),
                        'queue_number' => Order::generateQueueNumber(),
                        'total_price' => $totalPrice,
                        'status' => 'pending',
                        'notes' => $request->notes
                    ]);

                    foreach ($normalizedCart as $menuId => $item) {
                        $menu = Menu::find($menuId);

                        OrderItem::create([
                            'order_id' => $order->id,
                            'menu_id' => $menuId,
                            'quantity' => $item['quantity'],
                            'price' => $item['price'],
                            'variant_total' => 0,
                            'addon_total' => 0,
                            'final_price' => $item['price']
                        ]);

                        if ($menu) {
                            $menu->decrement('stock', $item['quantity']);
                        }
                    }

                    Payment::create([
                        'order_id' => $order->id,
                        'method' => 'cash',
                        'amount' => $totalPrice,
                        'status' => 'pending'
                    ]);

                    session()->forget('cart');
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollback();
                    throw $e;
                }
            }

            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membuat pesanan.');
        }
    }

    public function show(Order $order)
    {
        $order->load(['user', 'orderItems.menu', 'payment']);

        $user = Auth::user();
        if (method_exists($user, 'isSiswa') && $user->isSiswa() && $order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('orders.show', compact('order'));
    }

    
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,processing,ready,completed']);

        $order->update(['status' => $request->status]);

        if ($request->status === 'completed') {
            $order->payment()->update(['status' => 'paid']);
        }

        return redirect()->back()
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function addToCart(Request $request, Menu $menu)
    {
        $cart = session()->get('cart', []);
        $quantity = $request->quantity ?? 1;

        if ($menu->stock < $quantity) {
            return redirect()->back()
                ->with('error', 'Stok tidak mencukupi!');
        }

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity'] += $quantity;
        } else {
            $cart[$menu->id] = [
                'name' => $menu->name,
                'price' => $menu->price,
                'image' => $menu->image,
                'stock' => $menu->stock,
                'warung_id' => $menu->warung_id,
                'warung_name' => $menu->warung->name,
                'quantity' => $quantity,
                'variants' => []
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()
            ->with('success', 'Menu ditambahkan ke keranjang!');
    }

    public function addToCartWithVariant(Request $request)
    {
        $menuId = $request->menu_id;
        $quantity = $request->quantity ?? 1;
        $selectedVariants = $request->variants ?? [];

        $menu = Menu::findOrFail($menuId);
        
        if ($menu->stock < $quantity) {
            return redirect()->back()
                ->with('error', 'Stok tidak mencukupi!');
        }

        // Calculate total price with variants
        $basePrice = $menu->price;
        $variantPrice = 0;
        $variantDetails = [];

        foreach ($selectedVariants as $type => $variantId) {
            $variant = MenuVariant::findOrFail($variantId);
            $variantPrice += $variant->price;
            $variantDetails[] = [
                'type' => $type,
                'name' => $variant->name,
                'price' => $variant->price
            ];
        }

        $totalPrice = $basePrice + $variantPrice;

        $cart = session()->get('cart', []);
        $cartKey = $menuId . '_' . md5(serialize($selectedVariants));

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'menu_id' => $menuId,
                'name' => $menu->name,
                'base_price' => $basePrice,
                'price' => $totalPrice,
                'image' => $menu->image,
                'stock' => $menu->stock,
                'warung_id' => $menu->warung_id,
                'warung_name' => $menu->warung->name,
                'quantity' => $quantity,
                'variants' => $variantDetails
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('orders.create')
            ->with('success', 'Menu dengan varian ditambahkan ke keranjang!');
    }

    public function updateCart(Request $request)
    {
        $cart = session()->get('cart', []);
        $itemKey = $request->item_key ?? $request->menu_id;
        $quantity = (int) $request->quantity;

        if (isset($cart['items'][$itemKey])) {
            if ($quantity > 0) {
                $cart['items'][$itemKey]['quantity'] = $quantity;
                $cart['items'][$itemKey]['total_price'] = $cart['items'][$itemKey]['unit_price'] * $quantity;
                $cart['total'] = array_sum(array_column($cart['items'], 'total_price'));
                $cart['quantity'] = array_sum(array_column($cart['items'], 'quantity'));
                session()->put('cart', $cart);
            } else {
                unset($cart['items'][$itemKey]);
                session()->put('cart', $cart);
            }
        } elseif ($quantity > 0 && isset($cart[$itemKey])) {
            $cart[$itemKey]['quantity'] = $quantity;
            session()->put('cart', $cart);
        } else {
            unset($cart[$itemKey]);
            session()->put('cart', $cart);
        }

        return redirect()->route('orders.create')
            ->with('success', 'Keranjang diperbarui!');
    }

    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
        $itemKey = $request->item_key ?? $request->menu_id;

        if (isset($cart['items'][$itemKey])) {
            unset($cart['items'][$itemKey]);
            session()->put('cart', $cart);
        } elseif (isset($cart[$itemKey])) {
            unset($cart[$itemKey]);
            session()->put('cart', $cart);
        }

        return redirect()->route('orders.create')
            ->with('success', 'Item dihapus dari keranjang!');
    }

    public function clearCart()
    {
        session()->forget('cart');

        return redirect()->route('orders.create')
            ->with('success', 'Keranjang dikosongkan!');
    }
}
