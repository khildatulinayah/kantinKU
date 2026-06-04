@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Menu</h1>
        <p class="text-gray-600">Perbarui informasi menu</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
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
                               value="{{ old('name', $menu->name) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                            Harga *
                        </label>
                        <input type="number" id="price" name="price" required min="0" step="0.01"
                               value="{{ old('price', $menu->price) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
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
                                        @if(old('category_id', $menu->category_id) == $category->id) selected @endif>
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
                               value="{{ old('stock', $menu->stock) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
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
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">{{ old('description', $menu->description) }}</textarea>
                </div>
            </div>

            <!-- Image -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Gambar Menu</h2>
                <div>
                    @if($menu->image)
                        <div class="mb-2">
                            <img src="{{ asset('images/menus/' . $menu->image) }}" alt="Menu saat ini" 
                                 class="w-32 h-32 object-cover rounded border-2 border-gray-200">
                        </div>
                    @endif
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        Foto Menu
                    </label>
                    <input type="file" id="image" name="image" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max: 2MB. Kosongkan jika tidak ingin mengubah.</p>
                </div>
            </div>

            <!-- Variant Groups Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Grup Varian</h2>
                    <button type="button" onclick="addVariantGroup()" 
                            class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition text-sm">
                        + Tambah Grup Varian
                    </button>
                </div>
                <p class="text-sm text-gray-600 mb-4">Kelola pilihan varian seperti ukuran, rasa, atau level pedas</p>
                
                <div id="variantGroupsContainer">
                    @foreach($menu->variantGroups as $variantGroup)
                        <div class="variant-group bg-gray-50 p-4 rounded-lg mb-4" data-group-id="{{ $variantGroup->id }}">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-gray-900">{{ $variantGroup->name }}</h4>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">
                                        {{ $variantGroup->type === 'single' ? 'Pilihan Tunggal' : 'Multi Pilihan' }}
                                        @if($variantGroup->is_required) • Wajib @endif
                                    </span>
                                    <button type="button" onclick="removeVariantGroup(this)" 
                                            class="text-red-600 hover:text-red-800 text-sm">
                                        Hapus Grup
                                    </button>
                                </div>
                            </div>
                            
                            <div class="grid md:grid-cols-2 gap-4 mb-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Grup</label>
                                    <input type="text" value="{{ $variantGroup->name }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm"
                                           placeholder="Contoh: Pilih Varian">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Pilihan</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                                        <option value="single" {{ $variantGroup->type === 'single' ? 'selected' : '' }}>Pilihan Tunggal</option>
                                        <option value="multiple" {{ $variantGroup->type === 'multiple' ? 'selected' : '' }}>Multi Pilihan</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pilihan Varian:</label>
                                @foreach($variantGroup->variants as $variant)
                                    <div class="flex items-center space-x-2 bg-white p-2 rounded">
                                        <input type="text" value="{{ $variant->name }}" 
                                               class="flex-1 px-2 py-1 border border-gray-300 rounded text-sm"
                                               placeholder="Nama varian">
                                        <input type="number" value="{{ $variant->price }}" min="0" step="0.01"
                                               class="w-24 px-2 py-1 border border-gray-300 rounded text-sm"
                                               placeholder="Harga">
                                        <input type="number" value="{{ $variant->stock }}" min="0"
                                               class="w-20 px-2 py-1 border border-gray-300 rounded text-sm"
                                               placeholder="Stok">
                                        <button type="button" onclick="removeVariantOption(this)" 
                                                class="text-red-600 hover:text-red-800 text-sm">
                                            Hapus
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            
                            <button type="button" onclick="addVariantOption(this)" 
                                    class="mt-2 text-blue-600 hover:text-blue-800 text-sm">
                                + Tambah Pilihan
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Addon Groups Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Grup Tambahan</h2>
                    <button type="button" onclick="addAddonGroup()" 
                            class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition text-sm">
                        + Tambah Grup Tambahan
                    </button>
                </div>
                <p class="text-sm text-gray-600 mb-4">Kelola tambahan seperti topping, ekstra lauk, atau minuman</p>
                
                <div id="addonGroupsContainer">
                    @foreach($menu->addonGroups as $addonGroup)
                        <div class="addon-group bg-gray-50 p-4 rounded-lg mb-4" data-group-id="{{ $addonGroup->id }}">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-gray-900">{{ $addonGroup->name }}</h4>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">
                                        {{ $addonGroup->type === 'single' ? 'Pilihan Tunggal' : 'Multi Pilihan' }}
                                        @if($addonGroup->is_required) • Wajib @endif
                                    </span>
                                    <button type="button" onclick="removeAddonGroup(this)" 
                                            class="text-red-600 hover:text-red-800 text-sm">
                                        Hapus Grup
                                    </button>
                                </div>
                            </div>
                            
                            <div class="grid md:grid-cols-2 gap-4 mb-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Grup</label>
                                    <input type="text" value="{{ $addonGroup->name }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm"
                                           placeholder="Contoh: Tambahan">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Pilihan</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                                        <option value="single" {{ $addonGroup->type === 'single' ? 'selected' : '' }}>Pilihan Tunggal</option>
                                        <option value="multiple" {{ $addonGroup->type === 'multiple' ? 'selected' : '' }}>Multi Pilihan</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pilihan Tambahan:</label>
                                @foreach($addonGroup->addons as $addon)
                                    <div class="flex items-center space-x-2 bg-white p-2 rounded">
                                        <input type="text" value="{{ $addon->name }}" 
                                               class="flex-1 px-2 py-1 border border-gray-300 rounded text-sm"
                                               placeholder="Nama tambahan">
                                        <input type="number" value="{{ $addon->price }}" min="0" step="0.01"
                                               class="w-24 px-2 py-1 border border-gray-300 rounded text-sm"
                                               placeholder="Harga">
                                        <input type="number" value="{{ $addon->stock }}" min="0"
                                               class="w-20 px-2 py-1 border border-gray-300 rounded text-sm"
                                               placeholder="Stok">
                                        <button type="button" onclick="removeAddonOption(this)" 
                                                class="text-red-600 hover:text-red-800 text-sm">
                                            Hapus
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            
                            <button type="button" onclick="addAddonOption(this)" 
                                    class="mt-2 text-blue-600 hover:text-blue-800 text-sm">
                                + Tambah Pilihan
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Availability -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Ketersediaan</h2>
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_available" value="1"
                               @if(old('is_available', $menu->is_available)) checked @endif
                               class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                        <span class="ml-2 text-sm text-gray-700">Menu tersedia untuk dipesan</span>
                    </label>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between">
                <a href="{{ route('menus.index') }}" class="text-gray-600 hover:text-gray-900">
                    Batal
                </a>
                <div class="space-x-4">
                    <button type="submit" 
                            class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                        Update Menu
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let variantGroupCounter = {{ $menu->variantGroups->count() }};
let addonGroupCounter = {{ $menu->addonGroups->count() }};

// Add new variant group
function addVariantGroup() {
    variantGroupCounter++;
    const container = document.getElementById('variantGroupsContainer');
    const groupHtml = `
        <div class="variant-group bg-gray-50 p-4 rounded-lg mb-4" data-group-id="new_${variantGroupCounter}">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-medium text-gray-900">Grup Varian Baru</h4>
                <button type="button" onclick="removeVariantGroup(this)" 
                        class="text-red-600 hover:text-red-800 text-sm">
                    Hapus Grup
                </button>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Grup</label>
                    <input type="text" name="variant_groups[${variantGroupCounter}][name]" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm"
                           placeholder="Contoh: Pilih Varian" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Pilihan</label>
                    <select name="variant_groups[${variantGroupCounter}][type]" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm" required>
                        <option value="single">Pilihan Tunggal</option>
                        <option value="multiple">Multi Pilihan</option>
                    </select>
                </div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Wajib Dipilih?</label>
                    <select name="variant_groups[${variantGroupCounter}][is_required]" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimal Pilihan</label>
                    <input type="number" name="variant_groups[${variantGroupCounter}][min_selection]" 
                           value="1" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Maksimal Pilihan</label>
                    <input type="number" name="variant_groups[${variantGroupCounter}][max_selection]" 
                           min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm"
                           placeholder="Kosongkan jika tidak ada batas">
                </div>
            </div>
            
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilihan Varian:</label>
                <div class="variant-options" data-group="${variantGroupCounter}">
                    <div class="flex items-center space-x-2 bg-white p-2 rounded">
                        <input type="text" name="variant_groups[${variantGroupCounter}][variants][0][name]" 
                               class="flex-1 px-2 py-1 border border-gray-300 rounded text-sm"
                               placeholder="Nama varian" required>
                        <input type="number" name="variant_groups[${variantGroupCounter}][variants][0][price]" 
                               min="0" step="0.01" value="0"
                               class="w-24 px-2 py-1 border border-gray-300 rounded text-sm"
                               placeholder="Harga" required>
                        <input type="number" name="variant_groups[${variantGroupCounter}][variants][0][stock]" 
                               min="0" value="10"
                               class="w-20 px-2 py-1 border border-gray-300 rounded text-sm"
                               placeholder="Stok" required>
                        <button type="button" onclick="removeVariantOption(this)" 
                                class="text-red-600 hover:text-red-800 text-sm">
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
            
            <button type="button" onclick="addVariantOption(this)" 
                    class="mt-2 text-blue-600 hover:text-blue-800 text-sm">
                + Tambah Pilihan
            </button>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', groupHtml);
}

// Remove variant group
function removeVariantGroup(button) {
    if (confirm('Hapus grup varian ini? Semua pilihan di dalamnya akan ikut terhapus.')) {
        button.closest('.variant-group').remove();
    }
}

// Add variant option
function addVariantOption(button) {
    const group = button.closest('.variant-group');
    const groupId = group.querySelector('.variant-options').dataset.group;
    const optionsContainer = group.querySelector('.variant-options');
    const optionCount = optionsContainer.children.length;
    
    const optionHtml = `
        <div class="flex items-center space-x-2 bg-white p-2 rounded">
            <input type="text" name="variant_groups[${groupId}][variants][${optionCount}][name]" 
                   class="flex-1 px-2 py-1 border border-gray-300 rounded text-sm"
                   placeholder="Nama varian" required>
            <input type="number" name="variant_groups[${groupId}][variants][${optionCount}][price]" 
                   min="0" step="0.01" value="0"
                   class="w-24 px-2 py-1 border border-gray-300 rounded text-sm"
                   placeholder="Harga" required>
            <input type="number" name="variant_groups[${groupId}][variants][${optionCount}][stock]" 
                   min="0" value="10"
                   class="w-20 px-2 py-1 border border-gray-300 rounded text-sm"
                   placeholder="Stok" required>
            <button type="button" onclick="removeVariantOption(this)" 
                    class="text-red-600 hover:text-red-800 text-sm">
                Hapus
            </button>
        </div>
    `;
    
    optionsContainer.insertAdjacentHTML('beforeend', optionHtml);
}

// Remove variant option
function removeVariantOption(button) {
    const optionsContainer = button.closest('.variant-options');
    if (optionsContainer.children.length > 1) {
        button.closest('.flex').remove();
    } else {
        alert('Minimal harus ada satu pilihan varian.');
    }
}

// Add new addon group
function addAddonGroup() {
    addonGroupCounter++;
    const container = document.getElementById('addonGroupsContainer');
    const groupHtml = `
        <div class="addon-group bg-gray-50 p-4 rounded-lg mb-4" data-group-id="new_${addonGroupCounter}">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-medium text-gray-900">Grup Tambahan Baru</h4>
                <button type="button" onclick="removeAddonGroup(this)" 
                        class="text-red-600 hover:text-red-800 text-sm">
                    Hapus Grup
                </button>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Grup</label>
                    <input type="text" name="addon_groups[${addonGroupCounter}][name]" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm"
                           placeholder="Contoh: Tambahan" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Pilihan</label>
                    <select name="addon_groups[${addonGroupCounter}][type]" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm" required>
                        <option value="single">Pilihan Tunggal</option>
                        <option value="multiple">Multi Pilihan</option>
                    </select>
                </div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Wajib Dipilih?</label>
                    <select name="addon_groups[${addonGroupCounter}][is_required]" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                        <option value="0">Tidak</option>
                        <option value="1">Ya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimal Pilihan</label>
                    <input type="number" name="addon_groups[${addonGroupCounter}][min_selection]" 
                           value="0" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Maksimal Pilihan</label>
                    <input type="number" name="addon_groups[${addonGroupCounter}][max_selection]" 
                           min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm"
                           placeholder="Kosongkan jika tidak ada batas">
                </div>
            </div>
            
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilihan Tambahan:</label>
                <div class="addon-options" data-group="${addonGroupCounter}">
                    <div class="flex items-center space-x-2 bg-white p-2 rounded">
                        <input type="text" name="addon_groups[${addonGroupCounter}][addons][0][name]" 
                               class="flex-1 px-2 py-1 border border-gray-300 rounded text-sm"
                               placeholder="Nama tambahan" required>
                        <input type="number" name="addon_groups[${addonGroupCounter}][addons][0][price]" 
                               min="0" step="0.01" value="0"
                               class="w-24 px-2 py-1 border border-gray-300 rounded text-sm"
                               placeholder="Harga" required>
                        <input type="number" name="addon_groups[${addonGroupCounter}][addons][0][stock]" 
                               min="0" value="10"
                               class="w-20 px-2 py-1 border border-gray-300 rounded text-sm"
                               placeholder="Stok" required>
                        <button type="button" onclick="removeAddonOption(this)" 
                                class="text-red-600 hover:text-red-800 text-sm">
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
            
            <button type="button" onclick="addAddonOption(this)" 
                    class="mt-2 text-blue-600 hover:text-blue-800 text-sm">
                + Tambah Pilihan
            </button>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', groupHtml);
}

// Remove addon group
function removeAddonGroup(button) {
    if (confirm('Hapus grup tambahan ini? Semua pilihan di dalamnya akan ikut terhapus.')) {
        button.closest('.addon-group').remove();
    }
}

// Add addon option
function addAddonOption(button) {
    const group = button.closest('.addon-group');
    const groupId = group.querySelector('.addon-options').dataset.group;
    const optionsContainer = group.querySelector('.addon-options');
    const optionCount = optionsContainer.children.length;
    
    const optionHtml = `
        <div class="flex items-center space-x-2 bg-white p-2 rounded">
            <input type="text" name="addon_groups[${groupId}][addons][${optionCount}][name]" 
                   class="flex-1 px-2 py-1 border border-gray-300 rounded text-sm"
                   placeholder="Nama tambahan" required>
            <input type="number" name="addon_groups[${groupId}][addons][${optionCount}][price]" 
                   min="0" step="0.01" value="0"
                   class="w-24 px-2 py-1 border border-gray-300 rounded text-sm"
                   placeholder="Harga" required>
            <input type="number" name="addon_groups[${groupId}][addons][${optionCount}][stock]" 
                   min="0" value="10"
                   class="w-20 px-2 py-1 border border-gray-300 rounded text-sm"
                   placeholder="Stok" required>
            <button type="button" onclick="removeAddonOption(this)" 
                    class="text-red-600 hover:text-red-800 text-sm">
                Hapus
            </button>
        </div>
    `;
    
    optionsContainer.insertAdjacentHTML('beforeend', optionHtml);
}

// Remove addon option
function removeAddonOption(button) {
    const optionsContainer = button.closest('.addon-options');
    if (optionsContainer.children.length > 1) {
        button.closest('.flex').remove();
    } else {
        alert('Minimal harus ada satu pilihan tambahan.');
    }
}

// Form validation before submit
document.querySelector('form').addEventListener('submit', function(e) {
    const variantGroups = document.querySelectorAll('.variant-group');
    const addonGroups = document.querySelectorAll('.addon-group');
    
    // Validate at least one variant/addon option per group
    variantGroups.forEach(group => {
        const options = group.querySelectorAll('.variant-options .flex');
        if (options.length === 0) {
            e.preventDefault();
            alert('Setiap grup varian harus memiliki minimal satu pilihan.');
            return false;
        }
    });
    
    addonGroups.forEach(group => {
        const options = group.querySelectorAll('.addon-options .flex');
        if (options.length === 0) {
            e.preventDefault();
            alert('Setiap grup tambahan harus memiliki minimal satu pilihan.');
            return false;
        }
    });
});
</script>
@endsection
