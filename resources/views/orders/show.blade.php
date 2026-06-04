@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Detail Pesanan</h1>
        <p class="text-gray-600">Informasi lengkap pesanan Anda</p>
    </div>

    <!-- Order Info Card -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">No. Antrian: {{ $order->queue_number }}</h2>
                <p class="text-gray-600 mt-1">
                    {{ $order->created_at->format('d F Y, H:i') }}
                    @if($order->notes) • Catatan: {{ $order->notes }} @endif
                </p>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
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
            </div>
        </div>

        <!-- Order Items -->
        <div class="border-t pt-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h3>
            <div class="space-y-4">
                @foreach($order->orderItems as $item)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center flex-1">
                            @if($item->menu->image)
                                <img src="{{ asset('images/menus/' . $item->menu->image) }}" alt="{{ $item->menu->name }}" 
                                     class="w-16 h-16 rounded-lg object-cover mr-4">
                            @else
                                <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center mr-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">{{ $item->menu->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $item->menu->warung->name }}</p>
                                <p class="text-sm text-orange-600 font-medium">Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Total -->
        <div class="border-t mt-6 pt-6">
            <div class="flex justify-between items-center">
                <span class="text-lg font-semibold text-gray-900">Total Pembayaran</span>
                <span class="text-2xl font-bold text-orange-600">
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="border-t mt-6 pt-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pembayaran</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Metode Pembayaran</p>
                    <p class="font-medium text-gray-900">{{ ucfirst($order->payment->method) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Status Pembayaran</p>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                        @if($order->payment->status == 'paid') bg-green-100 text-green-800
                        @else bg-yellow-100 text-yellow-800
                        @endif">
                        {{ $order->payment->status == 'paid' ? 'Lunas' : 'Menunggu' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions for Penjual/Admin -->
    @if(Auth::user()->isPenjual() || Auth::user()->isAdmin())
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Status Pesanan</h3>
            
            @if($order->status == 'pending')
                <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="status" value="processing">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                        Proses Pesanan
                    </button>
                </form>
            @elseif($order->status == 'processing')
                <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="status" value="ready">
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
                        Pesanan Siap
                    </button>
                </form>
            @elseif($order->status == 'ready')
                <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                        Selesaikan Pesanan
                    </button>
                </form>
            @else
                <p class="text-gray-600">Pesanan sudah selesai</p>
            @endif
        </div>
    @endif

    <!-- Actions for Siswa -->
    @if(Auth::user()->isSiswa() && $order->user_id == Auth::id())
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengambilan</h3>
            
            @if($order->status == 'ready')
                <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">Pesanan Siap Diambil!</h3>
                            <div class="mt-2 text-sm text-green-700">
                                <p>Silakan ambil pesanan Anda di warung dengan nomor antrian <strong>{{ $order->queue_number }}</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($order->status == 'completed')
                <div class="bg-gray-50 border-l-4 border-gray-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-gray-800">Pesanan Selesai</h3>
                            <div class="mt-2 text-sm text-gray-700">
                                <p>Terima kasih! Pesanan Anda telah selesai.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Pesanan Sedang Diproses</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p>Pesanan Anda sedang diproses. Silakan tunggu notifikasi pesanan siap diambil.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Back Button -->
    <div class="mt-8 text-center">
        <a href="{{ route('orders.index') }}" class="inline-flex items-center text-orange-600 hover:text-orange-500">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Pesanan
        </a>
    </div>
</div>
@endsection
