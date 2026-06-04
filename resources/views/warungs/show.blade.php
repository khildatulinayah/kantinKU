@extends('layouts.app')

@section('title', $warung->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Warung Header -->
    <div class="bg-gradient-to-r from-orange-400 to-orange-600 rounded-xl p-6 mb-8 text-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                @if($warung->logo)
                    <img src="{{ asset('images/warungs/' . $warung->logo) }}" alt="{{ $warung->name }} Logo" 
                         class="w-20 h-20 rounded-full border-4 border-white shadow-lg object-cover mr-4">
                @else
                    <div class="w-20 h-20 rounded-full border-4 border-white shadow-lg bg-white flex items-center justify-center mr-4">
                        <span class="text-orange-500 font-bold text-2xl">{{ substr($warung->name, 0, 2) }}</span>
                    </div>
                @endif
                <div>
                    <h1 class="text-3xl font-bold mb-2">{{ $warung->name }}</h1>
                    <p class="text-orange-100 mb-1">{{ $warung->description }}</p>
                    <p class="text-orange-200 text-sm">Penjual: {{ $warung->user->name }}</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold">{{ $warung->menus->count() }}</div>
                <div class="text-orange-100">Menu Tersedia</div>
            </div>
        </div>
    </div>

    <!-- Menu Categories Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-8">
        <div class="flex flex-wrap gap-2">
            <button onclick="filterByCategory('all')" 
                    class="category-filter px-4 py-2 rounded-lg bg-orange-500 text-white hover:bg-orange-600 transition">
                Semua Menu
            </button>
            @foreach($warung->menus->pluck('category.name')->unique() as $category)
                <button onclick="filterByCategory('{{ strtolower($category) }}')" 
                        class="category-filter px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                    {{ $category }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Menu Grid -->
    <div id="menuGrid" class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($warung->menus as $menu)
            <div class="menu-item bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition" 
                 data-category="{{ strtolower($menu->category->name) }}">
                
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
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $menu->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $menu->category->name }}</p>
                            
                            @if($menu->variants->count() > 0)
                                <div class="mt-2 space-y-1">
                                    @php
                                        $sizeVariants = $menu->variants->where('type', 'size')->where('is_available', true);
                                        $flavorVariants = $menu->variants->where('type', 'flavor')->where('is_available', true);
                                        $toppingVariants = $menu->variants->where('type', 'topping')->where('is_available', true);
                                    @endphp
                                    
                                    @if($sizeVariants->count() > 0)
                                        <div class="text-sm text-gray-600">
                                            <span class="font-medium">Ukuran:</span>
                                            @foreach($sizeVariants as $variant)
                                                <span class="inline-block bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs mr-1">
                                                    {{ $variant->name }} (Rp {{ number_format($variant->price, 0, ',', '.') }})
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                    
                                    @if($flavorVariants->count() > 0)
                                        <div class="text-sm text-gray-600">
                                            <span class="font-medium">Rasa:</span>
                                            @foreach($flavorVariants as $variant)
                                                <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs mr-1">
                                                    {{ $variant->name }} (Rp {{ number_format($variant->price, 0, ',', '.') }})
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                    
                                    @if($toppingVariants->count() > 0)
                                        <div class="text-sm text-gray-600">
                                            <span class="font-medium">Toping:</span>
                                            @foreach($toppingVariants as $variant)
                                                <span class="inline-block bg-green-100 text-green-800 px-2 py-1 rounded text-xs mr-1">
                                                    {{ $variant->name }} (+Rp {{ number_format($variant->price, 0, ',', '.') }})
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @else
                                <p class="text-lg font-bold text-orange-600">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                @if($menu->is_available) bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                            </span>
                            <div class="mt-2">
                                <span class="text-sm text-gray-500">Stok: {{ $menu->stock }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    @if(Auth::user()->isSiswa())
                        <button onclick="showAddToCartModal({{ $menu->id }})" 
                                class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition
                                @if($menu->stock == 0) opacity-50 cursor-not-allowed @endif"
                                @if($menu->stock == 0) disabled @endif>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6"></path>
                            </svg>
                            Tambah ke Keranjang
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Empty State -->
    @if($warung->menus->count() == 0)
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada menu</h3>
            <p class="mt-1 text-sm text-gray-500">Warung ini belum menambahkan menu apa pun.</p>
        </div>
    @endif

    <!-- Back Button -->
    <div class="mt-8 text-center">
        <a href="{{ route('warungs.browse') }}" class="inline-flex items-center text-orange-600 hover:text-orange-500">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Warung
        </a>
    </div>
</div>

<!-- Add to Cart Modal -->
<div id="addToCartModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full mx-4 max-h-[90vh] overflow-y-auto">
        <!-- Header -->
        <div class="border-b border-gray-200 px-6 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Tambah ke Keranjang</h3>
                <button type="button" onclick="closeAddToCartModal()" 
                        class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Body -->
        <div class="px-6 py-4">
            <form id="addToCartForm" method="POST" action="">
                @csrf
                <input type="hidden" name="menu_id" id="modalMenuId">
                
                <!-- Menu Info -->
                <div id="modalMenuInfo" class="mb-6">
                    <!-- Menu info will be populated here -->
                </div>
                
                <!-- Variant Options (only shown if menu has variants) -->
                <div id="variantOptions" class="space-y-6 mb-6 hidden">
                    <!-- Variant options will be populated here -->
                </div>
                
                <!-- Quantity & Price Summary -->
                <div class="border-t border-gray-200 pt-6">
                    <div class="flex items-center justify-between mb-4">
                        <label class="text-sm font-medium text-gray-700">Jumlah</label>
                        <div class="flex items-center space-x-2">
                            <button type="button" onclick="decreaseQuantity()" 
                                    class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                </svg>
                            </button>
                            <input type="number" name="quantity" id="modalQuantity" value="1" min="1" 
                                   class="w-16 text-center border border-gray-300 rounded-md px-2 py-1">
                            <button type="button" onclick="increaseQuantity()" 
                                    class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Price Display -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Total Harga</span>
                        <span id="totalPrice" class="text-xl font-bold text-orange-600">Rp 0</span>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Footer -->
        <div class="border-t border-gray-200 px-6 py-4">
            <div class="flex gap-3">
                <button type="button" onclick="closeAddToCartModal()" 
                        class="flex-1 bg-gray-100 text-gray-700 px-4 py-3 rounded-lg hover:bg-gray-200 transition font-medium">
                    Batal
                </button>
                <button type="submit" form="addToCartForm"
                        class="flex-1 bg-orange-500 text-white px-4 py-3 rounded-lg hover:bg-orange-600 transition font-medium">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6"></path>
                    </svg>
                    Tambah ke Keranjang
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Category filter functionality
function filterByCategory(category) {
    const menuItems = document.querySelectorAll('.menu-item');
    const buttons = document.querySelectorAll('.category-filter');
    
    // Update button styles
    buttons.forEach(button => {
        button.classList.remove('bg-orange-500', 'text-white');
        button.classList.add('bg-gray-200', 'text-gray-700');
    });
    
    event.target.classList.remove('bg-gray-200', 'text-gray-700');
    event.target.classList.add('bg-orange-500', 'text-white');
    
    // Filter menu items
    menuItems.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}

// Add to Cart functionality
const menuData = @json($warung->menus->load('variants')->keyBy('id'));
let currentMenu = null;
let currentBasePrice = 0;

// Helper function for number formatting
function formatNumber(num) {
    return num.toLocaleString('id-ID');
}

function showAddToCartModal(menuId) {
    currentMenu = menuData[menuId];
    const modal = document.getElementById('addToCartModal');
    const form = document.getElementById('addToCartForm');
    const modalMenuId = document.getElementById('modalMenuId');
    const modalMenuInfo = document.getElementById('modalMenuInfo');
    const variantOptions = document.getElementById('variantOptions');
    
    modalMenuId.value = menuId;
    currentBasePrice = currentMenu.price;
    
    // Reset quantity
    document.getElementById('modalQuantity').value = 1;
    
    // Show menu info
    modalMenuInfo.innerHTML = `
        <div class="flex items-start space-x-4">
            ${currentMenu.image ? `<img src="/images/menus/${currentMenu.image}" alt="${currentMenu.name}" class="w-20 h-20 rounded-lg object-cover shadow-sm">` : ''}
            <div class="flex-1">
                <h4 class="font-semibold text-gray-900 text-lg">${currentMenu.name}</h4>
                <p class="text-sm text-gray-600 mb-2">${currentMenu.warung_name}</p>
                <p class="text-lg font-bold text-orange-600">Rp ${formatNumber(currentMenu.price)}</p>
            </div>
        </div>
    `;
    
    // Check if menu has variants
    const availableVariants = currentMenu.variants ? currentMenu.variants.filter(v => v.is_available) : [];
    
    if (availableVariants.length > 0) {
        // Show variant options
        variantOptions.classList.remove('hidden');
        variantOptions.innerHTML = '';
        
        // Group variants by type
        const variantsByType = {};
        availableVariants.forEach(variant => {
            if (!variantsByType[variant.type]) {
                variantsByType[variant.type] = [];
            }
            variantsByType[variant.type].push(variant);
        });
        
        // Generate variant options
        Object.keys(variantsByType).forEach(type => {
            let optionsHtml = `
                <div class="grid grid-cols-1 gap-2">
            `;
            
            variantsByType[type].forEach(variant => {
                const priceDisplay = `Rp ${formatNumber(variant.price)}`;
                optionsHtml += `
                    <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50 transition border-gray-200">
                        <input type="radio" name="variants[${type}]" value="${variant.id}" 
                               class="mr-3" required onchange="updateTotalPrice()">
                        <div class="flex-1">
                            <span class="font-medium text-gray-900">${variant.name}</span>
                            <span class="text-sm text-gray-600 ml-2">${priceDisplay}</span>
                        </div>
                    </label>
                `;
            });
            
            optionsHtml += `
                </div>
            `;
            
            variantOptions.innerHTML += optionsHtml;
        });
        
        // Set form action for variant submission
        form.action = '{{ route("orders.addToCartWithVariant") }}';
    } else {
        // Hide variant options for menu without variants
        variantOptions.classList.add('hidden');
        
        // Set form action for simple add to cart
        form.action = '{{ route("orders.addToCart", ":menuId") }}'.replace(':menuId', menuId);
    }
    
    // Update total price
    updateTotalPrice();
    
    // Show modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    modal.classList.add('items-center');
    modal.classList.add('justify-center');
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeAddToCartModal() {
    const modal = document.getElementById('addToCartModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    modal.classList.remove('items-center');
    modal.classList.remove('justify-center');
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

function increaseQuantity() {
    const input = document.getElementById('modalQuantity');
    const max = currentMenu ? currentMenu.stock : 999;
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
        updateTotalPrice();
    }
}

function decreaseQuantity() {
    const input = document.getElementById('modalQuantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
        updateTotalPrice();
    }
}

function updateTotalPrice() {
    const quantity = parseInt(document.getElementById('modalQuantity').value) || 1;
    let totalPrice = currentBasePrice;
    
    // Add variant prices if selected
    if (currentMenu && currentMenu.variants) {
        const variantInputs = document.querySelectorAll('#variantOptions input[type="radio"]:checked');
        variantInputs.forEach(input => {
            const variantId = parseInt(input.value);
            const variant = currentMenu.variants.find(v => v.id === variantId);
            if (variant) {
                totalPrice += variant.price;
            }
        });
    }
    
    const finalTotal = totalPrice * quantity;
    document.getElementById('totalPrice').textContent = `Rp ${formatNumber(finalTotal)}`;
}

// Handle quantity input change
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('modalQuantity');
    if (quantityInput) {
        quantityInput.addEventListener('input', updateTotalPrice);
    }
});

// Handle form submission
document.getElementById('addToCartForm').addEventListener('submit', function(e) {
    // Form will submit normally to the server
});

// Close modal when clicking backdrop
document.getElementById('addToCartModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddToCartModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('addToCartModal');
        if (!modal.classList.contains('hidden')) {
            closeAddToCartModal();
        }
    }
});
</script>
@endsection
