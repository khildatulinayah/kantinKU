@props(['menu', 'variants' => [], 'addons' => []])

<!-- Menu Detail Modal -->
<div x-data="menuModal({{ $menu->id }})" 
     x-show="isOpen" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50"
     style="display: none;">
    
    <div class="flex min-h-full items-center justify-center p-4">
        <div x-show="isOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.away="closeModal()"
             class="relative w-full max-w-2xl transform rounded-xl bg-white shadow-2xl transition-all">
            
            <!-- Close Button -->
            <button @click="closeModal()" 
                    class="absolute right-4 top-4 z-10 rounded-full bg-white p-2 text-gray-400 hover:text-gray-600 shadow-md">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Menu Image -->
            <div class="relative h-64 overflow-hidden rounded-t-xl">
                @if($menu->image)
                    <img src="{{ asset('storage/' . $menu->image) }}" 
                         alt="{{ $menu->name }}" 
                         class="h-full w-full object-cover">
                @else
                    <div class="h-full w-full bg-gradient-to-br from-orange-400 to-red-500"></div>
                @endif
                
                <!-- Menu Name Overlay -->
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-6">
                    <h2 class="text-2xl font-bold text-white">{{ $menu->name }}</h2>
                    <p class="text-lg text-white/90">{{ $menu->getFormattedPrice() }}</p>
                </div>
            </div>

            <!-- Menu Content -->
            <div class="max-h-[60vh] overflow-y-auto p-6">
                <!-- Description -->
                @if($menu->description)
                    <p class="mb-6 text-gray-600">{{ $menu->description }}</p>
                @endif

                <!-- Variants Section -->
                @if($variants->isNotEmpty())
                    <div class="mb-6 space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Pilihan Varian</h3>
                        
                        @foreach($variants as $variantGroup)
                            <div class="rounded-lg border border-gray-200 p-4">
                                <div class="mb-3 flex items-center justify-between">
                                    <label class="font-medium text-gray-900">
                                        {{ $variantGroup->name }}
                                        @if($variantGroup->is_required)
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    @if($variantGroup->type === 'multiple' && $variantGroup->max_selection)
                                        <span class="text-sm text-gray-500">
                                            Maks {{ $variantGroup->max_selection }} pilihan
                                        </span>
                                    @endif
                                </div>

                                <div class="space-y-2">
                                    @foreach($variantGroup->availableVariants as $variant)
                                        @if($variantGroup->type === 'single')
                                            <label class="flex cursor-pointer items-center rounded-lg border border-gray-200 p-3 hover:bg-gray-50 transition-colors">
                                                <input type="radio" 
                                                       name="variant_{{ $variantGroup->id }}" 
                                                       value="{{ $variant->id }}"
                                                       x-model="selectedVariants[{{ $variantGroup->id }}]"
                                                       @change="calculateTotal()"
                                                       class="h-4 w-4 text-orange-600 focus:ring-orange-500">
                                                <div class="ml-3 flex-1">
                                                    <span class="font-medium text-gray-900">{{ $variant->name }}</span>
                                                    <span class="text-gray-500">{{ $variant->getFormattedPrice() }}</span>
                                                </div>
                                            </label>
                                        @else
                                            <label class="flex cursor-pointer items-center rounded-lg border border-gray-200 p-3 hover:bg-gray-50 transition-colors">
                                                <input type="checkbox" 
                                                       value="{{ $variant->id }}"
                                                       x-model="selectedVariants[{{ $variantGroup->id }}]"
                                                       @change="calculateTotal()"
                                                       class="h-4 w-4 text-orange-600 focus:ring-orange-500 rounded">
                                                <div class="ml-3 flex-1">
                                                    <span class="font-medium text-gray-900">{{ $variant->name }}</span>
                                                    <span class="text-gray-500">{{ $variant->getFormattedPrice() }}</span>
                                                </div>
                                            </label>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Addons Section -->
                @if($addons->isNotEmpty())
                    <div class="mb-6 space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Tambahan</h3>
                        
                        @foreach($addons as $addonGroup)
                            <div class="rounded-lg border border-gray-200 p-4">
                                <div class="mb-3 flex items-center justify-between">
                                    <label class="font-medium text-gray-900">
                                        {{ $addonGroup->name }}
                                        @if($addonGroup->is_required)
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    @if($addonGroup->type === 'multiple' && $addonGroup->max_selection)
                                        <span class="text-sm text-gray-500">
                                            Maks {{ $addonGroup->max_selection }} pilihan
                                        </span>
                                    @endif
                                </div>

                                <div class="space-y-2">
                                    @foreach($addonGroup->availableAddons as $addon)
                                        @if($addonGroup->type === 'single')
                                            <label class="flex cursor-pointer items-center rounded-lg border border-gray-200 p-3 hover:bg-gray-50 transition-colors">
                                                <input type="radio" 
                                                       name="addon_{{ $addonGroup->id }}" 
                                                       value="{{ $addon->id }}"
                                                       x-model="selectedAddons[{{ $addonGroup->id }}]"
                                                       @change="calculateTotal()"
                                                       class="h-4 w-4 text-orange-600 focus:ring-orange-500">
                                                <div class="ml-3 flex-1">
                                                    <span class="font-medium text-gray-900">{{ $addon->name }}</span>
                                                    <span class="text-gray-500">{{ $addon->getFormattedPrice() }}</span>
                                                </div>
                                            </label>
                                        @else
                                            <label class="flex cursor-pointer items-center rounded-lg border border-gray-200 p-3 hover:bg-gray-50 transition-colors">
                                                <input type="checkbox" 
                                                       value="{{ $addon->id }}"
                                                       x-model="selectedAddons[{{ $addonGroup->id }}]"
                                                       @change="calculateTotal()"
                                                       class="h-4 w-4 text-orange-600 focus:ring-orange-500 rounded">
                                                <div class="ml-3 flex-1">
                                                    <span class="font-medium text-gray-900">{{ $addon->name }}</span>
                                                    <span class="text-gray-500">{{ $addon->getFormattedPrice() }}</span>
                                                </div>
                                            </label>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Notes Section -->
                <div class="mb-6">
                    <label class="mb-2 block font-medium text-gray-900">Catatan Pesanan</label>
                    <textarea x-model="notes" 
                              placeholder="Contoh: jangan pedas, nasi sedikit, tanpa bawang..."
                              rows="3"
                              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500"></textarea>
                </div>

                <!-- Quantity and Total Section -->
                <div class="border-t border-gray-200 pt-4">
                    <div class="mb-4 flex items-center justify-between">
                        <span class="font-medium text-gray-900">Jumlah</span>
                        <div class="flex items-center space-x-2">
                            <button @click="decreaseQuantity()" 
                                    class="rounded-lg bg-gray-100 p-2 text-gray-600 hover:bg-gray-200 disabled:opacity-50"
                                    :disabled="quantity <= 1">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                </svg>
                            </button>
                            <span x-text="quantity" class="w-8 text-center font-medium"></span>
                            <button @click="increaseQuantity()" 
                                    class="rounded-lg bg-gray-100 p-2 text-gray-600 hover:bg-gray-200">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-gray-900">Total</span>
                        <span x-text="formattedTotal" class="text-xl font-bold text-orange-600"></span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 rounded-b-xl">
                <div class="flex space-x-3">
                    <button @click="closeModal()" 
                            class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-3 font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button @click="addToCart()" 
                            :disabled="loading"
                            class="flex-1 rounded-lg bg-gradient-to-r from-orange-500 to-red-500 px-4 py-3 font-medium text-white hover:from-orange-600 hover:to-red-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!loading">Tambah ke Keranjang</span>
                        <span x-show="loading">Menambahkan...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function menuModal(menuId) {
    return {
        menuId: menuId,
        isOpen: false,
        loading: false,
        quantity: 1,
        notes: '',
        selectedVariants: {},
        selectedAddons: {},
        basePrice: {{ $menu->price }},
        totalPrice: {{ $menu->price }},
        formattedTotal: '{{ $menu->getFormattedPrice() }}',
        variantsData: @json($variants->map(function($group) {
            return [
                'id' => $group->id,
                'type' => $group->type,
                'variants' => $group->availableVariants->map(function($variant) {
                    return [
                        'id' => $variant->id,
                        'name' => $variant->name,
                        'price' => $variant->price
                    ];
                })
            ];
        })),
        addonsData: @json($addons->map(function($group) {
            return [
                'id' => $group->id,
                'type' => $group->type,
                'addons' => $group->availableAddons->map(function($addon) {
                    return [
                        'id' => $addon->id,
                        'name' => $addon->name,
                        'price' => $addon->price
                    ];
                })
            ];
        })),

        openModal() {
            this.isOpen = true;
            this.resetForm();
        },

        closeModal() {
            this.isOpen = false;
        },

        resetForm() {
            this.quantity = 1;
            this.notes = '';
            this.selectedVariants = {};
            this.selectedAddons = {};
            
            // Initialize empty arrays for multi-select groups
            this.variantsData.forEach(group => {
                if (group.type === 'multiple') {
                    this.selectedVariants[group.id] = [];
                }
            });
            
            this.addonsData.forEach(group => {
                if (group.type === 'multiple') {
                    this.selectedAddons[group.id] = [];
                }
            });
            
            this.calculateTotal();
        },

        increaseQuantity() {
            this.quantity++;
            this.calculateTotal();
        },

        decreaseQuantity() {
            if (this.quantity > 1) {
                this.quantity--;
                this.calculateTotal();
            }
        },

        calculateTotal() {
            let total = this.basePrice;
            
            // Add variant prices
            Object.values(this.selectedVariants).forEach(variantIds => {
                if (Array.isArray(variantIds)) {
                    variantIds.forEach(id => {
                        const variant = this.findVariantById(id);
                        if (variant) total += variant.price;
                    });
                } else if (variantIds) {
                    const variant = this.findVariantById(variantIds);
                    if (variant) total += variant.price;
                }
            });

            // Add addon prices
            Object.values(this.selectedAddons).forEach(addonIds => {
                if (Array.isArray(addonIds)) {
                    addonIds.forEach(id => {
                        const addon = this.findAddonById(id);
                        if (addon) total += addon.price;
                    });
                } else if (addonIds) {
                    const addon = this.findAddonById(addonIds);
                    if (addon) total += addon.price;
                }
            });

            this.totalPrice = total * this.quantity;
            this.formattedTotal = 'Rp' + this.totalPrice.toLocaleString('id-ID');
        },

        findVariantById(id) {
            for (let group of this.variantsData) {
                const variant = group.variants.find(v => v.id == id);
                if (variant) return variant;
            }
            return null;
        },

        findAddonById(id) {
            for (let group of this.addonsData) {
                const addon = group.addons.find(a => a.id == id);
                if (addon) return addon;
            }
            return null;
        },

        async addToCart() {
            this.loading = true;
            
            try {
                const response = await fetch(`/api/menus/${this.menuId}/add-to-cart`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        variants: this.flattenSelected(this.selectedVariants),
                        addons: this.flattenSelected(this.selectedAddons),
                        quantity: this.quantity,
                        notes: this.notes
                    })
                });

                const data = await response.json();
                
                if (data.success) {
                    this.closeModal();
                    // Trigger cart update event
                    window.dispatchEvent(new CustomEvent('cartUpdated'));
                    // Show success message
                    this.showNotification('Berhasil ditambahkan ke keranjang', 'success');
                } else {
                    this.showNotification(data.message || 'Gagal menambahkan ke keranjang', 'error');
                }
            } catch (error) {
                this.showNotification('Terjadi kesalahan', 'error');
            } finally {
                this.loading = false;
            }
        },

        flattenSelected(selected) {
            let result = [];
            Object.values(selected).forEach(items => {
                if (Array.isArray(items)) {
                    result = result.concat(items);
                } else if (items) {
                    result.push(items);
                }
            });
            return result;
        },

        showNotification(message, type) {
            // Simple notification - can be enhanced with a proper notification system
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-lg text-white ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
    }
}
</script>
