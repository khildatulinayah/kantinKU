@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Keranjang Belanja</h1>
        <p class="text-gray-600">Lihat dan kelola pesanan Anda</p>
    </div>

    @php
        $rawCart = session('cart', []);
        $cartItems = [];

        if (isset($rawCart['items']) && is_array($rawCart['items'])) {
            $cartItems = $rawCart['items'];
        } elseif (is_array($rawCart)) {
            $cartItems = $rawCart;
        }

        $cartTotal = $rawCart['total'] ?? collect($cartItems)->sum(function ($item) {
            return ($item['total_price'] ?? (($item['unit_price'] ?? 0) * ($item['quantity'] ?? 0)));
        });
    @endphp

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                @if(count($cartItems) > 0)
                    <div class="space-y-4">
                        @foreach($cartItems as $itemKey => $item)
                            @php
                                $variantNames = !empty($item['variant_ids'])
                                    ? \App\Models\Variant::whereIn('id', $item['variant_ids'])->pluck('name')->implode(', ')
                                    : '';

                                $addonNames = !empty($item['addon_ids'])
                                    ? \App\Models\Addon::whereIn('id', $item['addon_ids'])->pluck('name')->implode(', ')
                                    : '';
                            @endphp

                            <div class="flex items-center justify-between border-b pb-4">
                                <div class="flex items-center flex-1">
                                    @if(!empty($item['menu_image']))
                                        <img src="{{ asset('images/menus/' . $item['menu_image']) }}" alt="{{ $item['menu_name'] ?? $item['name'] }}" 
                                             class="w-16 h-16 rounded-lg object-cover mr-4">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center mr-4">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900">{{ $item['menu_name'] ?? $item['name'] }}</h3>
                                        <p class="text-sm text-gray-600">{{ $item['warung_name'] ?? '' }}</p>
                                        <div class="text-sm text-orange-600 font-medium">
                                            Rp {{ number_format($item['unit_price'] ?? ($item['price'] ?? 0), 0, ',', '.') }}
                                            @if($variantNames)
                                                <div class="text-xs text-gray-500 mt-1">{{ $variantNames }}</div>
                                            @endif
                                            @if($addonNames)
                                                <div class="text-xs text-gray-500 mt-1">Tambahan: {{ $addonNames }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <form action="{{ route('orders.updateCart') }}" method="POST" class="flex items-center">
                                        @csrf
                                        <input type="hidden" name="item_key" value="{{ $itemKey }}">
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" 
                                               min="1" max="99"
                                               class="w-16 px-2 py-1 border border-gray-300 rounded text-center">
                                        <button type="submit" class="ml-2 text-blue-600 hover:text-blue-800">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    <form action="{{ route('orders.removeFromCart') }}" method="POST"
                                          onsubmit="return confirm('Hapus item ini dari keranjang?')">
                                        @csrf
                                        <input type="hidden" name="item_key" value="{{ $itemKey }}">
                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Clear Cart -->
                    <div class="mt-6 pt-4 border-t">
                        <form action="{{ route('orders.clearCart') }}" method="POST" 
                              onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Keranjang Kosong</h3>
                        <p class="mt-1 text-sm text-gray-500">Belum ada menu di keranjang Anda.</p>
                        <div class="mt-6">
                            <a href="{{ route('warungs.browse') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition">
                                Jelajah Warung
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            @if(count($cartItems) > 0)
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                    
                    <!-- Items Summary -->
                    <div class="space-y-2 mb-4">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between text-sm">
                                <div class="text-gray-600">
                                    {{ $item['quantity'] }}x {{ $item['menu_name'] ?? $item['name'] }}
                                </div>
                                <span class="text-gray-900">Rp {{ number_format($item['total_price'] ?? (($item['unit_price'] ?? ($item['price'] ?? 0)) * $item['quantity']), 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Total -->
                    <div class="border-t pt-4 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-900">Total</span>
                            <span class="text-xl font-bold text-orange-600">
                                Rp {{ number_format($cartTotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Checkout Form -->
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        
                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Catatan (Opsional)
                            </label>
                            <textarea id="notes" name="notes" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                                      placeholder="Tambahkan catatan untuk pesanan Anda..."></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full bg-orange-500 text-white px-4 py-3 rounded-lg hover:bg-orange-600 transition font-medium">
                            Buat Pesanan
                        </button>
                    </form>

                    <!-- Back to Shopping -->
                    <div class="mt-4 text-center">
                        <a href="{{ route('warungs.browse') }}" class="text-orange-600 hover:text-orange-500 text-sm">
                            ← Lanjut Belanja
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
