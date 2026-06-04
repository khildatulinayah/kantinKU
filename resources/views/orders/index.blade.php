@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Daftar Pesanan</h1>
        <p class="text-gray-600">
            @if(Auth::user()->isSiswa())
                Riwayat pesanan Anda
            @elseif(Auth::user()->isPenjual())
                Pesanan dari warung "{{ Auth::user()->warung->name ?? 'Belum ada warung' }}"
            @else
                Semua pesanan di kantin
            @endif
        </p>
    </div>

    <!-- Filter Tabs (for penjual/admin) -->
    @if(Auth::user()->isPenjual() || Auth::user()->isAdmin())
        <div class="bg-white rounded-lg shadow-md p-4 mb-8">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('orders.index') }}" 
                   class="px-4 py-2 rounded-lg @if(!request()->get('status')) bg-orange-500 text-white @else bg-gray-200 text-gray-700 @endif hover:bg-orange-600 transition">
                    Semua
                </a>
                <a href="{{ route('orders.index', ['status' => 'pending']) }}" 
                   class="px-4 py-2 rounded-lg @if(request()->get('status') == 'pending') bg-orange-500 text-white @else bg-gray-200 text-gray-700 @endif hover:bg-orange-600 transition">
                    Menunggu Proses
                </a>
                <a href="{{ route('orders.index', ['status' => 'processing']) }}" 
                   class="px-4 py-2 rounded-lg @if(request()->get('status') == 'processing') bg-orange-500 text-white @else bg-gray-200 text-gray-700 @endif hover:bg-orange-600 transition">
                    Sedang Diproses
                </a>
                <a href="{{ route('orders.index', ['status' => 'ready']) }}" 
                   class="px-4 py-2 rounded-lg @if(request()->get('status') == 'ready') bg-orange-500 text-white @else bg-gray-200 text-gray-700 @endif hover:bg-orange-600 transition">
                    Siap Diambil
                </a>
                <a href="{{ route('orders.index', ['status' => 'completed']) }}" 
                   class="px-4 py-2 rounded-lg @if(request()->get('status') == 'completed') bg-orange-500 text-white @else bg-gray-200 text-gray-700 @endif hover:bg-orange-600 transition">
                    Selesai
                </a>
            </div>
        </div>
    @endif

    <!-- Orders List -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                No. Antrian
                            </th>
                            @if(Auth::user()->isAdmin() || (Auth::user()->isPenjual() && !Auth::user()->warung))
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Pelanggan
                                </th>
                            @endif
                            @if(Auth::user()->isAdmin())
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Warung
                                </th>
                            @endif
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Waktu
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($orders as $order)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900">{{ $order->queue_number }}</span>
                                </td>
                                @if(Auth::user()->isAdmin() || (Auth::user()->isPenjual() && !Auth::user()->warung))
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $order->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $order->user->email }}</div>
                                    </td>
                                @endif
                                @if(Auth::user()->isAdmin())
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            @if($order->orderItems->first())
                                                {{ $order->orderItems->first()->menu->warung->name }}
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </td>
                                @endif
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                                        @elseif($order->status == 'ready') bg-green-100 text-green-800
                                        @elseif($order->status == 'completed') bg-gray-100 text-gray-800
                                        @endif">
                                        @if($order->status == 'pending') Menunggu Proses
                                        @elseif($order->status == 'processing') Sedang Diproses
                                        @elseif($order->status == 'ready') Siap Diambil
                                        @elseif($order->status == 'completed') Selesai
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $order->created_at->format('d M H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('orders.show', $order) }}" 
                                       class="text-orange-600 hover:text-orange-900">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada pesanan</h3>
                <p class="mt-1 text-sm text-gray-500">
                    @if(Auth::user()->isSiswa())
                        Belum ada pesanan yang dibuat.
                    @else
                        Belum ada pesanan masuk.
                    @endif
                </p>
                @if(Auth::user()->isSiswa())
                    <div class="mt-6">
                        <a href="{{ route('warungs.browse') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition">
                            Mulai Belanja
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Stats Summary (for penjual/admin) -->
    @if(Auth::user()->isPenjual() || Auth::user()->isAdmin())
        <div class="mt-8 grid md:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="bg-yellow-100 p-3 rounded-lg mr-4">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Menunggu Proses</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ $orders->where('status', 'pending')->count() }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-lg mr-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Sedang Diproses</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ $orders->where('status', 'processing')->count() }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-lg mr-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Siap Diambil</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ $orders->where('status', 'ready')->count() }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-3 rounded-lg mr-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Revenue</p>
                        <p class="text-2xl font-bold text-gray-900">
                            Rp {{ number_format($orders->where('payment.status', 'paid')->sum('total_price'), 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
