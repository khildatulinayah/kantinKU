@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="min-h-screen overflow-hidden">

    <!-- HERO -->
    <div class="relative mb-8">

        <!-- BACKGROUND BLUR -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-0 w-72 h-72 bg-orange-300/30 rounded-full blur-3xl"></div>
            <div class="absolute top-20 right-0 w-80 h-80 bg-yellow-300/30 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 w-72 h-72 bg-pink-200/20 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10">

            <!-- TOP HERO -->
            <div class="bg-gradient-to-br from-orange-500 via-orange-400 to-yellow-400 rounded-[40px] p-8 md:p-12 shadow-2xl text-white overflow-hidden">

                <div class="absolute top-0 right-0 opacity-10 text-[200px] font-black leading-none">
                    🍔
                </div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-10">

                    <div class="max-w-2xl">

                        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-xl border border-white/20 px-4 py-2 rounded-full mb-6">
                            <div class="w-2 h-2 bg-green-300 rounded-full animate-pulse"></div>
                            <span class="text-sm font-semibold">
                                Admin Dashboard
                            </span>
                        </div>

                        <h1 class="text-5xl md:text-6xl font-black leading-tight mb-5">
                            Monitoring
                            <br>
                            KantinKU 🚀
                        </h1>

                        <p class="text-orange-100 text-lg leading-relaxed">
                            Pantau seluruh aktivitas kantin sekolah,
                            mulai dari pesanan, warung,
                            hingga analytics dengan tampilan modern.
                        </p>

                    </div>

                    <!-- QUICK STATS -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 min-w-[320px]">

                        <div class="bg-white/15 backdrop-blur-xl border border-white/20 rounded-3xl p-5">
                            <p class="text-orange-100 text-sm mb-2">
                                Total Warung
                            </p>

                            <h2 class="text-4xl font-black">
                                {{ $totalWarungs ?? 0 }}
                            </h2>
                        </div>

                        <div class="bg-white/15 backdrop-blur-xl border border-white/20 rounded-3xl p-5">
                            <p class="text-orange-100 text-sm mb-2">
                                Total Pesanan
                            </p>

                            <h2 class="text-4xl font-black">
                                {{ $totalOrders ?? 0 }}
                            </h2>
                        </div>

                        <div class="bg-white/15 backdrop-blur-xl border border-white/20 rounded-3xl p-5 sm:col-span-2">
                            <p class="text-orange-100 text-sm mb-2">
                                Total Pendapatan
                            </p>

                            <h2 class="text-4xl font-black">
                                Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
                            </h2>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- MINI STATS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white/70 backdrop-blur-xl rounded-[30px] p-7 shadow-xl border border-white/50 hover:-translate-y-1 transition-all duration-300">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-gray-500 text-sm mb-2">
                        Pending Order
                    </p>

                    <h2 class="text-4xl font-black text-yellow-500">
                        {{ $pendingOrders ?? 0 }}
                    </h2>
                </div>

                <div class="w-16 h-16 rounded-2xl bg-yellow-100 flex items-center justify-center text-3xl">
                    ⏳
                </div>

            </div>

        </div>

        <div class="bg-white/70 backdrop-blur-xl rounded-[30px] p-7 shadow-xl border border-white/50 hover:-translate-y-1 transition-all duration-300">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-gray-500 text-sm mb-2">
                        Diproses
                    </p>

                    <h2 class="text-4xl font-black text-blue-500">
                        {{ $processingOrders ?? 0 }}
                    </h2>
                </div>

                <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl">
                    ⚡
                </div>

            </div>

        </div>

        <div class="bg-white/70 backdrop-blur-xl rounded-[30px] p-7 shadow-xl border border-white/50 hover:-translate-y-1 transition-all duration-300">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-gray-500 text-sm mb-2">
                        Selesai
                    </p>

                    <h2 class="text-4xl font-black text-green-500">
                        {{ $completedOrders ?? 0 }}
                    </h2>
                </div>

                <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-3xl">
                    ✅
                </div>

            </div>

        </div>

    </div>

    <!-- CHARTS -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">

        <!-- REVENUE -->
        <div class="xl:col-span-2 bg-white/70 backdrop-blur-xl rounded-[35px] p-7 shadow-2xl border border-white/50">

            <div class="flex items-center justify-between mb-8">

                <div>
                    <h2 class="text-2xl font-black text-gray-800">
                        Grafik Pendapatan
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Statistik pemasukan mingguan
                    </p>
                </div>

                <div class="flex gap-2">

                    <button class="bg-orange-500 text-white px-4 py-2 rounded-2xl text-sm font-semibold shadow-lg">
                        Minggu
                    </button>

                    <button class="bg-gray-100 text-gray-600 px-4 py-2 rounded-2xl text-sm font-semibold">
                        Bulan
                    </button>

                </div>

            </div>

            <div class="bg-white rounded-3xl p-5 border border-orange-100">
                <div class="h-[320px]">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

        </div>

        <!-- DONUT -->
        <div class="bg-white/70 backdrop-blur-xl rounded-[35px] p-7 shadow-2xl border border-white/50">

            <h2 class="text-2xl font-black text-gray-800 mb-1">
                Status Pesanan
            </h2>

            <p class="text-gray-500 mb-6">
                Distribusi pesanan hari ini
            </p>

            <div class="bg-white rounded-3xl p-5 border border-orange-100 mb-6">
                <div class="h-[260px]">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

            <div class="space-y-4">

                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 bg-yellow-400 rounded-full"></div>
                        <span class="text-gray-600">
                            Pending
                        </span>
                    </div>

                    <span class="font-black text-gray-800">
                        {{ $pendingOrders ?? 0 }}
                    </span>

                </div>

                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 bg-blue-400 rounded-full"></div>
                        <span class="text-gray-600">
                            Processing
                        </span>
                    </div>

                    <span class="font-black text-gray-800">
                        {{ $processingOrders ?? 0 }}
                    </span>

                </div>

                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 bg-green-400 rounded-full"></div>
                        <span class="text-gray-600">
                            Completed
                        </span>
                    </div>

                    <span class="font-black text-gray-800">
                        {{ $completedOrders ?? 0 }}
                    </span>

                </div>

            </div>

        </div>

    </div>

    <!-- TABLES -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <!-- ORDERS -->
        <div class="bg-white/70 backdrop-blur-xl rounded-[35px] p-7 shadow-2xl border border-white/50">

            <div class="flex items-center justify-between mb-6">

                <div>
                    <h2 class="text-2xl font-black text-gray-800">
                        Pesanan Terbaru
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Aktivitas terbaru
                    </p>
                </div>

                <a href="{{ route('orders.index') }}"
                    class="text-orange-500 font-bold hover:text-orange-600">
                    Lihat Semua →
                </a>

            </div>

            <div class="space-y-4">

                @foreach($recentOrders->take(5) as $order)

                <div class="bg-white rounded-3xl p-5 border border-orange-100 hover:shadow-xl transition">

                    <div class="flex items-center justify-between gap-4">

                        <div>

                            <h3 class="text-lg font-black text-gray-800">
                                {{ $order->queue_number }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $order->user->name }}
                            </p>

                        </div>

                        <div class="text-right">

                            <p class="font-black text-gray-800">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </p>

                            <span class="inline-flex mt-2 px-3 py-1 rounded-full text-xs font-bold
                                @if($order->status == 'pending')
                                    bg-yellow-100 text-yellow-700
                                @elseif($order->status == 'processing')
                                    bg-blue-100 text-blue-700
                                @elseif($order->status == 'ready')
                                    bg-green-100 text-green-700
                                @elseif($order->status == 'completed')
                                    bg-gray-100 text-gray-700
                                @endif
                            ">
                                {{ ucfirst($order->status) }}
                            </span>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

        <!-- WARUNG -->
        <div class="bg-white/70 backdrop-blur-xl rounded-[35px] p-7 shadow-2xl border border-white/50">

            <div class="flex items-center justify-between mb-6">

                <div>
                    <h2 class="text-2xl font-black text-gray-800">
                        Statistik Warung
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Performa warung
                    </p>
                </div>

                <a href="{{ route('warungs.index') }}"
                    class="text-orange-500 font-bold hover:text-orange-600">
                    Lihat Semua →
                </a>

            </div>

            @php
                $warungs = \App\Models\Warung::with('user')->take(5)->get();
            @endphp

            <div class="space-y-4">

                @foreach($warungs as $warung)

                <div class="bg-white rounded-3xl p-5 border border-orange-100 hover:shadow-xl transition">

                    <div class="flex items-center justify-between gap-4">

                        <div class="flex items-center gap-4">

                            @if($warung->logo)

                                <img src="{{ asset('images/warungs/' . $warung->logo) }}"
                                    class="w-14 h-14 rounded-2xl object-cover shadow-lg">

                            @else

                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-orange-500 to-yellow-400 flex items-center justify-center text-white font-black shadow-lg">
                                    {{ substr($warung->name, 0, 2) }}
                                </div>

                            @endif

                            <div>

                                <h3 class="font-black text-gray-800">
                                    {{ $warung->name }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    {{ $warung->user->name }}
                                </p>

                            </div>

                        </div>

                        <div class="text-right">

                            <p class="font-black text-gray-800">
                                Rp {{ number_format(rand(100000, 1000000), 0, ',', '.') }}
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ rand(10,100) }} Pesanan
                            </p>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const revenueCtx = document.getElementById('revenueChart');

    if(revenueCtx){

        new Chart(revenueCtx, {
            type: 'line',

            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],

                datasets: [{
                    label: 'Pendapatan',

                    data: [
                        1200000,
                        1900000,
                        1500000,
                        2500000,
                        2200000,
                        3000000,
                        2800000
                    ],

                    borderColor: '#f97316',
                    backgroundColor: 'rgba(249,115,22,0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 4,
                    pointBackgroundColor: '#f97316',
                    pointRadius: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f3f4f6'
                        },

                        ticks: {
                            callback: function(value){
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

    }

    const statusCtx = document.getElementById('statusChart');

    if(statusCtx){

        new Chart(statusCtx, {

            type: 'doughnut',

            data: {
                labels: ['Pending', 'Processing', 'Completed'],

                datasets: [{
                    data: [
                        {{ $pendingOrders ?? 5 }},
                        {{ $processingOrders ?? 8 }},
                        {{ $completedOrders ?? 25 }}
                    ],

                    backgroundColor: [
                        '#facc15',
                        '#60a5fa',
                        '#4ade80'
                    ],

                    borderWidth: 0,
                    borderRadius: 10
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                cutout: '70%'
            }

        });

    }

</script>

@endsection