@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-100">

    <!-- Header -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 text-7xl">🍔</div>
            <div class="absolute top-24 right-20 text-6xl">🍟</div>
            <div class="absolute bottom-10 left-1/3 text-7xl">🥤</div>
        </div>

        <div class="relative max-w-7xl mx-auto px-6 pt-10 pb-8">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-[2rem] p-8 md:p-10 text-white shadow-2xl">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

                    <div>
                        <div class="inline-flex items-center bg-white/20 backdrop-blur-md px-4 py-2 rounded-full text-sm font-medium">
                            👋 Halo, {{ Auth::user()->name }}
                        </div>

                        <h1 class="text-4xl md:text-5xl font-black leading-tight mt-5">
                            Mau makan apa <br>
                            hari ini?
                        </h1>

                        <p class="text-orange-100 text-lg mt-4 max-w-xl">
                            Jelajahi berbagai warung dan pesan makanan favoritmu dengan cepat.
                        </p>

                        <div class="flex flex-wrap gap-4 mt-8">
                            <a href="{{ route('menus.index') }}"
                               class="bg-white text-orange-600 px-6 py-3 rounded-2xl font-semibold hover:scale-105 transition">
                                🍜 Lihat Menu
                            </a>

                            <a href="{{ route('orders.create') }}"
                               class="bg-white/20 backdrop-blur-md border border-white/20 px-6 py-3 rounded-2xl font-semibold hover:bg-white/30 transition">
                                🛒 Keranjang
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white/15 backdrop-blur-md rounded-3xl p-5 min-w-[150px]">
                            <p class="text-orange-100 text-sm">Warung Aktif</p>
                            <h2 class="text-3xl font-black mt-2">
                                {{ \App\Models\Warung::where('is_active', true)->count() }}
                            </h2>
                        </div>

                        <div class="bg-white/15 backdrop-blur-md rounded-3xl p-5 min-w-[150px]">
                            <p class="text-orange-100 text-sm">Menu Tersedia</p>
                            <h2 class="text-3xl font-black mt-2">
                                {{ \App\Models\Menu::count() }}
                            </h2>
                        </div>

                        <div class="bg-white/15 backdrop-blur-md rounded-3xl p-5 min-w-[150px]">
                            <p class="text-orange-100 text-sm">Keranjang</p>
                            <h2 class="text-3xl font-black mt-2">
                                {{ count(session()->get('cart', [])) }}
                            </h2>
                        </div>

                        <div class="bg-white/15 backdrop-blur-md rounded-3xl p-5 min-w-[150px]">
                            <p class="text-orange-100 text-sm">Pesanan</p>
                            <h2 class="text-3xl font-black mt-2">
                                {{ $userOrders->count() }}
                            </h2>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Active Order -->
    @if($activeOrder)
    <div class="max-w-7xl mx-auto px-6 mb-8">
        <div class="bg-white rounded-[2rem] shadow-lg border border-orange-100 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                <div>
                    <p class="text-sm text-gray-500">Pesanan Aktif</p>

                    <div class="flex items-center gap-4 mt-3">
                        <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center text-2xl">
                            🍜
                        </div>

                        <div>
                            <h2 class="text-3xl font-black text-gray-900">
                                {{ $activeOrder->queue_number }}
                            </h2>

                            <p class="text-gray-500">
                                Rp {{ number_format($activeOrder->total_price, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4">

                    <span class="px-5 py-2 rounded-full text-sm font-semibold
                        @if($activeOrder->status == 'pending') bg-yellow-100 text-yellow-700
                        @elseif($activeOrder->status == 'processing') bg-blue-100 text-blue-700
                        @elseif($activeOrder->status == 'ready') bg-green-100 text-green-700
                        @endif">

                        {{ ucfirst($activeOrder->status) }}
                    </span>

                    <a href="{{ route('orders.show', $activeOrder) }}"
                       class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-2xl font-semibold transition">
                        Detail
                    </a>

                </div>

            </div>
        </div>
    </div>
    @endif

    <!-- Popular Warungs -->
    <div class="max-w-7xl mx-auto px-6 pb-14">

        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-3xl font-black text-gray-900">
                    Warung Populer
                </h2>

                <p class="text-gray-500 mt-1">
                    Pilih makanan favoritmu 🍜
                </p>
            </div>

            <a href="{{ route('warungs.browse') }}"
               class="text-orange-500 hover:text-orange-600 font-bold">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">

            @php
                $popularWarungs = \App\Models\Warung::with('menus')
                    ->where('is_active', true)
                    ->orderBy('name')
                    ->take(6)
                    ->get();
            @endphp

            @foreach($popularWarungs as $warung)

            <div class="bg-white rounded-[2rem] overflow-hidden shadow-md hover:shadow-2xl transition duration-300 border border-gray-100 group">

                <!-- Banner -->
                <div class="relative h-48 overflow-hidden">

                    @if($warung->banner)
<img src="{{ asset('images/warungs/' . $warung->banner) }}"
                             alt="{{ $warung->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-r from-orange-400 via-orange-500 to-orange-600 flex items-center justify-center">
                            <span class="text-6xl">🍜</span>
                        </div>
                    @endif

                    <div class="absolute inset-0 bg-black/20"></div>

                    <!-- Logo -->
                    <div class="absolute -bottom-8 left-6">

                        @if($warung->logo)
                            <img src="{{ asset('images/warungs/' . $warung->logo) }}"
                                 alt="{{ $warung->name }}"
                                 class="w-20 h-20 rounded-3xl border-4 border-white object-cover shadow-xl bg-white">
                        @else
                            <div class="w-20 h-20 rounded-3xl border-4 border-white bg-orange-100 flex items-center justify-center shadow-xl">
                                <span class="text-orange-500 font-black text-xl">
                                    {{ substr($warung->name, 0, 2) }}
                                </span>
                            </div>
                        @endif

                    </div>

                </div>

                <!-- Content -->
                <div class="pt-12 p-6">

                    <div class="flex items-start justify-between">

                        <div>
                            <h3 class="text-xl font-black text-gray-900">
                                {{ $warung->name }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $warung->user->name }}
                            </p>
                        </div>

                        <div class="bg-orange-100 text-orange-600 text-xs font-bold px-3 py-2 rounded-full">
                            {{ $warung->menus->count() }} Menu
                        </div>

                    </div>

                    <p class="text-gray-600 text-sm leading-relaxed mt-4">
                        {{ \Illuminate\Support\Str::limit($warung->description, 90) }}
                    </p>

                    <div class="flex items-center justify-between mt-6">

                        <div class="flex items-center gap-1 text-yellow-500 text-sm">
                            ⭐⭐⭐⭐⭐
                            <span class="text-gray-500 ml-1">(4.9)</span>
                        </div>

                        <a href="{{ route('warungs.show', $warung) }}"
                           class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition">
                            Kunjungi
                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        <!-- Recent Orders -->
        <div class="mt-14">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-3xl font-black text-gray-900">
                        Pesanan Terbaru
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Riwayat pesanan kamu
                    </p>
                </div>
            </div>

            @if($userOrders->count() > 0)

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                @foreach($userOrders as $order)

                <div class="bg-white rounded-3xl shadow-md border border-gray-100 p-6">

                    <div class="flex items-start justify-between">

                        <div>
                            <h3 class="text-xl font-black text-gray-900">
                                {{ $order->queue_number }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $order->created_at->format('d M Y • H:i') }}
                            </p>
                        </div>

                        <span class="px-4 py-2 rounded-full text-xs font-semibold
                            @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                            @elseif($order->status == 'processing') bg-blue-100 text-blue-700
                            @elseif($order->status == 'ready') bg-green-100 text-green-700
                            @elseif($order->status == 'completed') bg-gray-100 text-gray-700
                            @endif">

                            {{ ucfirst($order->status) }}
                        </span>

                    </div>

                    <div class="mt-6 flex items-center justify-between">

                        <div>
                            <p class="text-sm text-gray-500">
                                Total Pembayaran
                            </p>

                            <h2 class="text-2xl font-black text-orange-500 mt-1">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </h2>
                        </div>

                        <a href="{{ route('orders.show', $order) }}"
                           class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-2xl text-sm font-semibold transition">
                            Detail
                        </a>

                    </div>

                </div>

                @endforeach

            </div>

            @else

            <div class="bg-white rounded-3xl p-10 text-center border border-dashed border-gray-300">
                <div class="text-6xl mb-4">
                    🍜
                </div>

                <h3 class="text-2xl font-black text-gray-900">
                    Belum Ada Pesanan
                </h3>

                <p class="text-gray-500 mt-2">
                    Yuk mulai pesan makanan favoritmu sekarang.
                </p>

                <a href="{{ route('menus.index') }}"
                   class="inline-flex mt-6 bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-2xl font-semibold transition">
                    Jelajah Menu
                </a>
            </div>

            @endif

        </div>

    </div>
</div>
@endsection