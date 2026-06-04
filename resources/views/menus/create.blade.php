@extends('layouts.app')

@section('title', 'Tambah Menu')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Tambah Menu Baru</h1>
        <p class="text-gray-600">
            @if(Auth::user()->isPenjual())
                Tambah menu ke warung "{{ Auth::user()->warung->name }}"
            @else
                Tambah menu baru
            @endif
        </p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                    @foreach ($errors->all() as $error)
                        <span class="block">{{ $error }}</span>
                    @endforeach
                </div>
            @endif

            <!-- Basic Information -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Menu *
                        </label>
                        <input type="text" id="name" name="name" required
                               value="{{ old('name') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                               placeholder="Nasi Goreng">
                    </div>
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                            Harga *
                        </label>
                        <input type="number" id="price" name="price" required min="0" step="0.01"
                               value="{{ old('price') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                               placeholder="15000">
                    </div>
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori *
                        </label>
                        <select id="category_id" name="category_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        @if(old('category_id') == $category->id) selected @endif>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700 mb-2">
                            Stok *
                        </label>
                        <input type="number" id="stock" name="stock" required min="0"
                               value="{{ old('stock', 10) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                               placeholder="10">
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi</h2>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi Menu
                    </label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                              placeholder="Nasi goreng spesial dengan telur, ayam, dan sayuran segar">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Image -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Gambar Menu</h2>
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        Foto Menu
                    </label>
                    <input type="file" id="image" name="image" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max: 2MB. Opsional.</p>
                </div>
            </div>

            <!-- Variants Section -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Varian Menu (Opsional)</h2>
                <p class="text-sm text-gray-600 mb-4">Tambahkan pilihan untuk menu ini</p>
                
                <div class="space-y-6">
                    <!-- Variants (Single Selection) -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-medium text-gray-900 mb-3">1. Variants / Pilihan Utama</h3>
                        <p class="text-sm text-gray-600 mb-3">Pilihan utama produk (hanya satu yang bisa dipilih)</p>
                        <p class="text-xs text-gray-500 mb-3">Contoh: Original, Telur, Sosis, Bakso, Spesial</p>
                        
                        <div id="variantsContainer" class="space-y-2">
                            <!-- Variant items will be added here dynamically -->
                        </div>
                        <button type="button" onclick="addVariant('variant')" 
                                class="mt-3 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition text-sm">
                            + Tambah Variant
                        </button>
                    </div>
                    
                    <!-- Levels (Single Selection) -->
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-medium text-gray-900 mb-3">2. Levels / Tingkatan</h3>
                        <p class="text-sm text-gray-600 mb-3">Pilihan tingkatan (hanya satu yang bisa dipilih)</p>
                        <p class="text-xs text-gray-500 mb-3">Contoh: Level 1, Level 2, Level 3</p>
                        
                        <div id="levelsContainer" class="space-y-2">
                            <!-- Level items will be added here dynamically -->
                        </div>
                        <button type="button" onclick="addVariant('level')" 
                                class="mt-3 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition text-sm">
                            + Tambah Level
                        </button>
                    </div>
                    
                    <!-- Add-ons (Multiple Selection) -->
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-medium text-gray-900 mb-3">3. Add-ons / Tambahan</h3>
                        <p class="text-sm text-gray-600 mb-3">Tambahan opsional (bisa pilih banyak)</p>
                        <p class="text-xs text-gray-500 mb-3">Contoh: Telur, Keju, Sosis, Nasi, Sambal</p>
                        
                        <div id="addonsContainer" class="space-y-2">
                            <!-- Add-on items will be added here dynamically -->
                        </div>
                        <button type="button" onclick="addVariant('addon')" 
                                class="mt-3 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition text-sm">
                            + Tambah Add-on
                        </button>
                    </div>
                </div>
            </div>

            <!-- Warung Info (for admin) -->
            @if(Auth::user()->isAdmin())
                <div class="mb-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Warung</h2>
                    <div>
                        <label for="warung_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Warung *
                        </label>
                        <select id="warung_id" name="warung_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                            <option value="">Pilih Warung</option>
                            @foreach($warungs as $warung)
                                <option value="{{ $warung->id }}" 
                                        @if(old('warung_id') == $warung->id) selected @endif>
                                    {{ $warung->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="flex items-center justify-between">
                <a href="{{ route('menus.index') }}" class="text-gray-600 hover:text-gray-900">
                    Batal
                </a>
                <div class="space-x-4">
                    <button type="submit" 
                            class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                        Tambah Menu
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let variantIndex = 0;

function addVariant(type = 'variant') {
    let container, index;
    
    if (type === 'variant') {
        container = document.getElementById('variantsContainer');
        index = variantIndex++;
    } else if (type === 'level') {
        container = document.getElementById('levelsContainer');
        index = variantIndex++;
    } else if (type === 'addon') {
        container = document.getElementById('addonsContainer');
        index = variantIndex++;
    }
    
    const variantHtml = `
        <div class="variant-item bg-white p-3 rounded-lg border" id="${type}-${index}">
            <div class="flex justify-between items-start mb-3">
                <h4 class="font-medium text-gray-900">${type === 'variant' ? 'Variant' : type === 'level' ? 'Level' : 'Add-on'} #${index + 1}</h4>
                <button type="button" onclick="removeVariant('${type}-${index}')" 
                        class="text-red-600 hover:text-red-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6h1m-10 0v6h12a2 2 0 002-2V6a2 2 0 00-2-2h-4m-6 6h12a2 2 0 002 2v6"></path>
                    </svg>
                </button>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama ${type === 'variant' ? 'Variant' : type === 'level' ? 'Level' : 'Add-on'} *
                    </label>
                    <input type="text" name="${type}s[${index}][name]" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                           placeholder="${type === 'variant' ? 'Contoh: Original, Telur, Sosis' : type === 'level' ? 'Contoh: Level 1, Level 2' : 'Contoh: Telur, Keju, Sosis'}">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Harga *
                    </label>
                    <input type="number" name="${type}s[${index}][price]" required min="0" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                           placeholder="0">
                    <p class="text-xs text-gray-500 mt-1">
                        ${type === 'addon' ? 'Harga tambahan untuk add-on' : 'Harga untuk ' + (type === 'variant' ? 'variant utama' : 'tingkatan')}
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Stok *
                    </label>
                    <input type="number" name="${type}s[${index}][stock]" required min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                           placeholder="10">
                </div>
            </div>
            
            <div class="mt-4">
                <label class="flex items-center">
                    <input type="checkbox" name="${type}s[${index}][is_available]" value="1" checked
                           class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                    <span class="ml-2 text-sm text-gray-700">Tersedia</span>
                </label>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', variantHtml);
}

function removeVariant(variantId) {
    const element = document.getElementById(variantId);
    if (element) {
        element.remove();
    }
}

// Add one variant by default for better UX
document.addEventListener('DOMContentLoaded', function() {
    addVariant('variant');
});
</script>
@endsection
