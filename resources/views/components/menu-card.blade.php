@props(['menu', 'showModal' => true])

<div class="group relative overflow-hidden rounded-xl bg-white shadow-md transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
    <!-- Menu Image -->
    <div class="relative h-48 overflow-hidden">
        @if($menu->image)
            <img src="{{ asset('storage/' . $menu->image) }}" 
                 alt="{{ $menu->name }}" 
                 class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-110">
        @else
            <div class="h-full w-full bg-gradient-to-br from-orange-400 to-red-500 flex items-center justify-center">
                <span class="text-white text-2xl font-bold">{{ Str::limit($menu->name, 2) }}</span>
            </div>
        @endif

        <!-- Availability Badge -->
        @if(!$menu->is_available)
            <div class="absolute top-2 right-2 rounded-full bg-red-500 px-3 py-1 text-xs font-medium text-white">
                Habis
            </div>
        @endif

        <!-- Quick Actions -->
        @if($showModal && $menu->is_available)
            <div class="absolute inset-0 bg-black/40 opacity-0 transition-opacity duration-300 group-hover:opacity-100 flex items-center justify-center">
                <button @click="$refs.menuModal.openModal()" 
                        class="rounded-lg bg-white px-4 py-2 font-medium text-gray-900 hover:bg-gray-100 transition-colors">
                    Lihat Detail
                </button>
            </div>
        @endif
    </div>

    <!-- Menu Info -->
    <div class="p-4">
        <div class="mb-2">
            <h3 class="font-semibold text-gray-900 group-hover:text-orange-600 transition-colors">
                {{ $menu->name }}
            </h3>
            @if($menu->description)
                <p class="mt-1 text-sm text-gray-600 line-clamp-2">{{ $menu->description }}</p>
            @endif
        </div>

        <div class="flex items-center justify-between">
            <div>
                <span class="text-lg font-bold text-orange-600">{{ $menu->getFormattedPrice() }}</span>
                @if($menu->hasVariants() || $menu->hasAddons())
                    <span class="ml-2 text-xs text-gray-500">+</span>
                @endif
            </div>

            @if($showModal && $menu->is_available)
                <button @click="$refs.menuModal.openModal()" 
                        class="rounded-lg bg-orange-500 p-2 text-white hover:bg-orange-600 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </button>
            @endif
        </div>

        <!-- Stock Info -->
        @if($menu->stock > 0 && $menu->stock <= 10)
            <p class="mt-2 text-xs text-orange-600">Stok tersisa: {{ $menu->stock }}</p>
        @endif
    </div>

    <!-- Menu Modal (if enabled) -->
    @if($showModal)
        <div x-ref="menuModal">
            <x-menu-modal 
                :menu="$menu"
                :variants="$menu->getVariantsWithGroups()"
                :addons="$menu->getAddonsWithGroups()" />
        </div>
    @endif
</div>
