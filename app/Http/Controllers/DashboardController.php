<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isPenjual()) {
            return $this->penjualDashboard();
        } else {
            return $this->siswaDashboard();
        }
    }

    private function adminDashboard()
    {
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::whereHas('payment', function($query) {
            $query->where('status', 'paid');
        })->sum('total_price');
        
        $todayOrders = Order::whereDate('created_at', today())->count();
        $pendingOrders = Order::where('status', 'pending')->count();

        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.admin', compact(
            'totalUsers', 'totalOrders', 'totalRevenue',
            'todayOrders', 'pendingOrders', 'recentOrders'
        ));
    }

    private function penjualDashboard()
    {
        $user = Auth::user();
        $warungId = $user->warung->id ?? 0;

        $todayOrders = Order::with(['user', 'orderItems.menu'])
            ->whereHas('orderItems.menu', function($query) use ($warungId) {
                $query->where('warung_id', $warungId);
            })
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->get();

        $pendingOrders = Order::whereHas('orderItems.menu', function($query) use ($warungId) {
                $query->where('warung_id', $warungId);
            })->where('status', 'pending')->count();
            
        $processingOrders = Order::whereHas('orderItems.menu', function($query) use ($warungId) {
                $query->where('warung_id', $warungId);
            })->where('status', 'processing')->count();
            
        $readyOrders = Order::whereHas('orderItems.menu', function($query) use ($warungId) {
                $query->where('warung_id', $warungId);
            })->where('status', 'ready')->count();

        $totalMenus = Menu::where('warung_id', $warungId)->count();
        $availableMenus = Menu::where('warung_id', $warungId)->where('is_available', true)->count();
        $lowStockMenus = Menu::where('warung_id', $warungId)->where('stock', '<', 5)->where('is_available', true)->get();

        return view('dashboard.penjual', compact(
            'todayOrders', 'pendingOrders', 'processingOrders',
            'readyOrders', 'totalMenus', 'availableMenus', 'lowStockMenus'
        ));
    }

    private function siswaDashboard()
    {
        $userOrders = Order::with(['orderItems.menu', 'payment'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $activeOrder = Order::with(['orderItems.menu', 'payment'])
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'processing', 'ready'])
            ->first();

        $popularMenus = Menu::with('category')
            ->where('is_available', true)
            ->orderBy('name')
            ->limit(6)
            ->get();

        return view('dashboard.siswa', compact(
            'userOrders', 'activeOrder', 'popularMenus'
        ));
    }
}
