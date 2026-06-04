@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Daftar Menu Kantin</h1>
        <p class="text-gray-600">Pilih makanan favoritmu dan pesan dengan mudah</p>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-8">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="Cari menu..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
            <div class="md:w-48">
                <select id="categoryFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            @if(Auth::user()->isPenjual() || Auth::user()->isAdmin())
                <a href="{{ route('menus.create') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition">
                    + Tambah Menu
                </a>
            @endif
        </div>
    </div>

    <!-- Cart Summary -->
    @if(Auth::user()->isSiswa())
    <div class="mb-6 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90">Keranjang Belanja</p>
                <p class="text-xl font-bold">
                    <span id="cartCount">0</span> item • 
                    <span id="cartTotal">Rp0</span>
                </p>
            </div>
            <a href="{{ route('orders.create') }}" 
               class="bg-white text-orange-600 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                Lihat Keranjang
            </a>
        </div>
    </div>
    @endif

    <!-- Menu Grid -->
    <div id="menuGrid" class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($menus as $menu)
            @if(Auth::user()->isSiswa())
                <x-menu-card :menu="$menu" />
            @else
                <div class="menu-item bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition" 
                     data-category="{{ $menu->category_id }}" data-name="{{ strtolower($menu->name) }}">
                    
                    <!-- Menu Image -->
                    <div class="relative">
                        @if($menu->image)
                            <img src="{{ asset('images/menus/' . $menu->image) }}" alt="{{ $menu->name }}" 
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif
                        
                        <!-- Category Badge -->
                        <div class="absolute top-2 left-2">
                            <span class="bg-orange-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                {{ $menu->category->name }}
                            </span>
                        </div>

                        <!-- Stock Status -->
                        @if($menu->stock <= 5 && $menu->stock > 0)
                            <div class="absolute top-2 right-2">
                                <span class="bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                    Stok: {{ $menu->stock }}
                                </span>
                            </div>
                        @elseif($menu->stock == 0)
                            <div class="absolute top-2 right-2">
                                <span class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                    Habis
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Menu Info -->
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-2">{{ $menu->name }}</h3>
                        
                        @if($menu->description)
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $menu->description }}</p>
                        @endif

                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xl font-bold text-orange-600">
                                {{ $menu->getFormattedPrice() }}
                            </span>
                            <span class="text-sm text-gray-500">
                                Stok: {{ $menu->stock }}
                            </span>
                        </div>

                        <!-- Actions -->
                        @if(Auth::user()->isPenjual() || Auth::user()->isAdmin())
                            <div class="flex gap-2">
                                <a href="{{ route('menus.edit', $menu) }}" 
                                   class="flex-1 bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition text-sm text-center">
                                    Edit
                                </a>
                                <form action="{{ route('menus.toggle', $menu) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full {{ $menu->is_available ? 'bg-gray-500 hover:bg-gray-600' : 'bg-green-500 hover:bg-green-600' }} 
                                                   text-white px-3 py-1 rounded transition text-sm">
                                        {{ $menu->is_available ? 'Nonaktif' : 'Aktif' }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <!-- Empty State -->
    @if($menus->count() == 0)
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada menu</h3>
            <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan menu pertama.</p>
            @if(Auth::user()->isPenjual() || Auth::user()->isAdmin())
                <div class="mt-6">
                    <a href="{{ route('menus.create') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition">
                        + Tambah Menu
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>

<script>
// Update cart display
async function updateCartDisplay() {
    try {
        const response = await fetch('/api/cart/count');
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('cartCount').textContent = data.data.count;
            document.getElementById('cartTotal').textContent = data.data.formatted_total;
        }
    } catch (error) {
        console.error('Error updating cart display:', error);
    }
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const menuItems = document.querySelectorAll('.menu-item');
    
    menuItems.forEach(item => {
        const name = item.dataset.name;
        if (name.includes(searchTerm)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
});

// Category filter
document.getElementById('categoryFilter').addEventListener('change', function(e) {
    const categoryId = e.target.value;
    const menuItems = document.querySelectorAll('.menu-item');
    
    menuItems.forEach(item => {
        if (!categoryId || item.dataset.category === categoryId) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
});

// Initialize cart display on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartDisplay();
});

// Listen for cart updates from menu modal
window.addEventListener('cartUpdated', function() {
    updateCartDisplay();
});
</script>
@endsection
