@extends('layouts.app')

@section('title', 'Jelajah Warung')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Jelajah Warung Kantin</h1>
        <p class="text-gray-600">Temukan berbagai warung dan pilih menu favoritmu</p>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-8">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="Cari warung..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
            <div class="md:w-48">
                <select id="categoryFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <option value="">Semua Kategori</option>
                    <option value="makanan">Makanan</option>
                    <option value="minuman">Minuman</option>
                    <option value="snack">Snack</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Warung Grid -->
    <div id="warungGrid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($warungs as $warung)
            <div class="warung-item bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition" 
                 data-name="{{ strtolower($warung->name) }}">
                
                <!-- Warung Banner -->
                <div class="relative h-48 bg-gradient-to-r from-orange-400 to-orange-600">
                    @if($warung->banner)
                        <img src="{{ asset('images/warungs/' . $warung->banner) }}" alt="{{ $warung->name }}" 
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <div class="text-center text-white">
                                <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                <p class="text-lg font-semibold">{{ $warung->name }}</p>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Warung Logo Overlay -->
                    <div class="absolute bottom-4 left-4">
                        @if($warung->logo)
                            <img src="{{ asset('images/warungs/' . $warung->logo) }}" alt="{{ $warung->name }} Logo" 
                                 class="w-16 h-16 rounded-full border-4 border-white shadow-lg object-cover">
                        @else
                            <div class="w-16 h-16 rounded-full border-4 border-white shadow-lg bg-white flex items-center justify-center">
                                <span class="text-orange-500 font-bold text-lg">{{ substr($warung->name, 0, 2) }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Warung Info -->
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $warung->name }}</h3>
                    
                    @if($warung->description)
                        <p class="text-sm text-gray-600 mb-3">{{ Str::limit($warung->description, 80) }}</p>
                    @endif

                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $warung->menus->count() }} Menu
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ $warung->user->name }}
                        </div>
                    </div>

                    <!-- Menu Preview -->
                    @if($warung->menus->count() > 0)
                        <div class="mb-3">
                            <p class="text-xs text-gray-500 mb-1">Menu Populer:</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach($warung->menus->take(3) as $menu)
                                    <span class="text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded-full">
                                        {{ $menu->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Action Button -->
                    <div class="flex gap-2">
                        <a href="{{ route('warungs.show', $warung) }}" 
                           class="flex-1 bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition text-center">
                            Lihat Menu
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Empty State -->
    @if($warungs->count() == 0)
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada warung</h3>
            <p class="mt-1 text-sm text-gray-500">Admin belum menambahkan warung apa pun.</p>
        </div>
    @endif
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const warungItems = document.querySelectorAll('.warung-item');
    
    warungItems.forEach(item => {
        const name = item.dataset.name;
        if (name.includes(searchTerm)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>
@endsection
