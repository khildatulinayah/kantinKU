@extends('layouts.app')

@section('title', 'Dashboard Penjual')

@section('content')

<div class="min-h-screen bg-[#f8fafc] relative overflow-hidden">

    <!-- BACKGROUND -->
    <div class="absolute inset-0 -z-10 overflow-hidden">

        <div class="absolute top-0 left-0 w-96 h-96 bg-orange-300/20 rounded-full blur-3xl"></div>

        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-blue-300/20 rounded-full blur-3xl"></div>

    </div>

    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-400 rounded-[35px] p-8 text-white shadow-2xl mb-8 relative overflow-hidden">

            <div class="absolute right-0 top-0 opacity-10 text-[180px] font-black leading-none">
                🍔
            </div>

            <div class="relative z-10">

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                    <div>

                        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-xl px-4 py-2 rounded-full mb-4">

                            <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>

                            <span class="text-sm font-semibold">
                                Dashboard Penjual
                            </span>

                        </div>

                        <h1 class="text-4xl md:text-5xl font-black mb-3 leading-tight">
                            Kelola Warungmu
                        </h1>

                        <p class="text-orange-100 text-lg">
                            Pantau pesanan, stok, dan menu dengan tampilan modern.
                        </p>

                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="bg-white text-orange-500 hover:bg-orange-50 transition px-6 py-3 rounded-2xl font-bold shadow-lg"
                        >
                            Logout
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- WARUNG INFO -->
        @if(Auth::user()->warung)

        <div class="bg-white rounded-[30px] shadow-xl border border-gray-100 p-6 mb-8">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                <div class="flex items-center gap-5">

                    @if(Auth::user()->warung->logo)

                        <img
                            src="{{ asset('images/warungs/' . Auth::user()->warung->logo) }}"
                            class="w-24 h-24 rounded-3xl object-cover shadow-lg"
                        >

                    @else

                        <div class="w-24 h-24 rounded-3xl bg-orange-100 flex items-center justify-center shadow-lg">

                            <span class="text-orange-500 text-3xl font-black">
                                {{ substr(Auth::user()->warung->name, 0, 2) }}
                            </span>

                        </div>

                    @endif

                    <div>

                        <h2 class="text-3xl font-black text-gray-900">
                            {{ Auth::user()->warung->name }}
                        </h2>

                        <p class="text-gray-500 mt-2">
                            {{ Auth::user()->warung->description }}
                        </p>

                        <div class="flex items-center gap-3 mt-4">

                            <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-semibold">
                                Aktif
                            </span>

                            <span class="text-gray-500 text-sm">
                                {{ Auth::user()->warung->menus->count() }} Menu
                            </span>

                        </div>

                    </div>

                </div>

                <a
                    href="{{ route('menus.index') }}"
                    class="bg-orange-500 hover:bg-orange-600 transition text-white px-6 py-4 rounded-2xl font-bold shadow-lg text-center"
                >
                    Kelola Menu
                </a>

            </div>

        </div>

        @endif

        <!-- STATS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <div class="bg-white rounded-[28px] p-6 shadow-xl border border-gray-100">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Menunggu
                        </p>

                        <h2 class="text-4xl font-black text-gray-900 mt-2">
                            {{ $pendingOrders }}
                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-yellow-100 flex items-center justify-center text-3xl">
                        ⏳
                    </div>

                </div>

            </div>

            <div class="bg-white rounded-[28px] p-6 shadow-xl border border-gray-100">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Diproses
                        </p>

                        <h2 class="text-4xl font-black text-gray-900 mt-2">
                            {{ $processingOrders }}
                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl">
                        ⚡
                    </div>

                </div>

            </div>

            <div class="bg-white rounded-[28px] p-6 shadow-xl border border-gray-100">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Ready
                        </p>

                        <h2 class="text-4xl font-black text-gray-900 mt-2">
                            {{ $readyOrders }}
                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-3xl">
                        ✅
                    </div>

                </div>

            </div>

            <div class="bg-white rounded-[28px] p-6 shadow-xl border border-gray-100">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Total Menu
                        </p>

                        <h2 class="text-4xl font-black text-gray-900 mt-2">
                            {{ $totalMenus }}
                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center text-3xl">
                        🍜
                    </div>

                </div>

            </div>

        </div>

        <!-- QUICK ACTION -->
        <div class="grid md:grid-cols-3 gap-6 mb-8">

            <a
                href="{{ route('menus.create') }}"
                class="bg-white rounded-[30px] p-6 shadow-xl border border-gray-100 hover:-translate-y-1 transition"
            >

                <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center text-3xl mb-5">
                    ➕
                </div>

                <h3 class="text-2xl font-black text-gray-900 mb-2">
                    Tambah Menu
                </h3>

                <p class="text-gray-500">
                    Tambahkan menu baru ke warungmu.
                </p>

            </a>

            <a
                href="{{ route('menus.index') }}"
                class="bg-white rounded-[30px] p-6 shadow-xl border border-gray-100 hover:-translate-y-1 transition"
            >

                <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mb-5">
                    🍔
                </div>

                <h3 class="text-2xl font-black text-gray-900 mb-2">
                    Kelola Menu
                </h3>

                <p class="text-gray-500">
                    Edit, hapus, dan atur stok menu.
                </p>

            </a>

            <a
                href="{{ route('categories.index') }}"
                class="bg-white rounded-[30px] p-6 shadow-xl border border-gray-100 hover:-translate-y-1 transition"
            >

                <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-3xl mb-5">
                    🏷️
                </div>

                <h3 class="text-2xl font-black text-gray-900 mb-2">
                    Kategori
                </h3>

                <p class="text-gray-500">
                    Kelola kategori makanan dan minuman.
                </p>

            </a>

        </div>

        <!-- PESANAN -->
        <div class="bg-white rounded-[35px] shadow-2xl border border-gray-100 p-8">

            <div class="flex items-center justify-between mb-8">

                <div>

                    <h2 class="text-3xl font-black text-gray-900">
                        Pesanan Hari Ini
                    </h2>

                    <p class="text-gray-500 mt-1">
                        {{ $todayOrders->count() }} pesanan masuk
                    </p>

                </div>

            </div>

            @if($todayOrders->count() > 0)

                <div class="space-y-5">

                    @foreach($todayOrders as $order)

                    <div class="border border-gray-100 rounded-[28px] p-6 bg-gray-50">

                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-5">

                            <div>

                                <h3 class="text-2xl font-black text-gray-900">
                                    {{ $order->queue_number }}
                                </h3>

                                <p class="text-gray-500">
                                    {{ $order->user->name }}
                                </p>

                            </div>

                            <div class="text-left lg:text-right">

                                <span class="px-4 py-2 rounded-full text-sm font-bold
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($order->status == 'processing') bg-blue-100 text-blue-700
                                    @elseif($order->status == 'ready') bg-green-100 text-green-700
                                    @else bg-gray-100 text-gray-700
                                    @endif">

                                    {{ ucfirst($order->status) }}

                                </span>

                                <h4 class="text-2xl font-black text-orange-500 mt-3">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </h4>

                            </div>

                        </div>

                        <!-- ITEMS -->
                        <div class="space-y-3 mb-5">

                            @foreach($order->orderItems as $item)

                            <div class="flex items-center justify-between bg-white rounded-2xl px-4 py-3">

                                <div>

                                    <p class="font-bold text-gray-900">
                                        {{ $item->quantity }}x {{ $item->menu->name }}
                                    </p>

                                </div>

                                <p class="font-semibold text-gray-700">
                                    Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </p>

                            </div>

                            @endforeach

                        </div>

                        <!-- BUTTON -->
                        @if($order->status != 'completed')

                        <div>

                            @if($order->status == 'pending')

                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="status" value="processing">

                                <button
                                    type="submit"
                                    class="w-full bg-blue-500 hover:bg-blue-600 transition text-white font-bold py-4 rounded-2xl"
                                >
                                    Proses Pesanan
                                </button>
                            </form>

                            @elseif($order->status == 'processing')

                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="status" value="ready">

                                <button
                                    type="submit"
                                    class="w-full bg-green-500 hover:bg-green-600 transition text-white font-bold py-4 rounded-2xl"
                                >
                                    Tandai Siap Diambil
                                </button>
                            </form>

                            @elseif($order->status == 'ready')

                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="status" value="completed">

                                <button
                                    type="submit"
                                    class="w-full bg-gray-700 hover:bg-black transition text-white font-bold py-4 rounded-2xl"
                                >
                                    Selesaikan Pesanan
                                </button>
                            </form>

                            @endif

                        </div>

                        @endif

                    </div>

                    @endforeach

                </div>

            @else

                <div class="text-center py-20">

                    <div class="text-7xl mb-5">
                        🍔
                    </div>

                    <h3 class="text-3xl font-black text-gray-900 mb-2">
                        Belum Ada Pesanan
                    </h3>

                    <p class="text-gray-500">
                        Pesanan pelanggan akan muncul di sini.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection