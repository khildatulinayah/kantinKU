<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use App\Models\Warung;
use App\Models\MenuVariant;
use App\Models\VariantGroup;
use App\Models\Variant;
use App\Models\AddonGroup;
use App\Models\Addon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isPenjual()) {
            // Penjual only sees their own warung's menus
            $warungId = $user->warung->id ?? 0;
            $menus = Menu::with('category', 'warung', 'variants', 'variantGroups.variants', 'addonGroups.addons')
                ->where('warung_id', $warungId)
                ->orderBy('name')
                ->get();
        } else {
            // Siswa sees all available menus
            $menus = Menu::with('category', 'warung', 'variants', 'variantGroups.variants', 'addonGroups.addons')
                ->where('is_available', true)
                ->orderBy('name')
                ->get();
        }

        $categories = Category::orderBy('name')->get();
        $warungs = Warung::where('is_active', true)->orderBy('name')->get();

        return view('menus.index', compact('menus', 'categories', 'warungs'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $warungs = Warung::where('is_active', true)->orderBy('name')->get();
        
        return view('menus.create', compact('categories', 'warungs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'warung_id' => 'required_if:role,admin|exists:warungs,id',
            'stock' => 'required|integer|min:0',
            'is_available' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'variants' => 'array',
            'variants.*.name' => 'nullable|string|max:255',
            'variants.*.type' => 'nullable|in:variant,level,addon',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'nullable|integer|min:0',
            'variants.*.is_available' => 'boolean',
            'levels' => 'array',
            'levels.*.name' => 'nullable|string|max:255',
            'levels.*.price' => 'nullable|numeric|min:0',
            'levels.*.stock' => 'nullable|integer|min:0',
            'levels.*.is_available' => 'boolean',
            'addons' => 'array',
            'addons.*.name' => 'nullable|string|max:255',
            'addons.*.price' => 'nullable|numeric|min:0',
            'addons.*.stock' => 'nullable|integer|min:0',
            'addons.*.is_available' => 'boolean'
        ]);

        $data = $request->except('image', 'variants');
        
        // Automatically assign warung_id for penjual
        if (Auth::user()->isPenjual()) {
            $data['warung_id'] = Auth::user()->warung->id ?? 0;
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/menus'), $imageName);
            $data['image'] = $imageName;
        }

        $menu = Menu::create($data);

        // Handle variants
        if ($request->has('variants')) {
            foreach ($request->variants as $variantData) {
                if (!empty($variantData['name'])) {
                    MenuVariant::create([
                        'menu_id' => $menu->id,
                        'name' => $variantData['name'],
                        'type' => 'variant',
                        'price' => $variantData['price'],
                        'stock' => $variantData['stock'],
                        'is_available' => isset($variantData['is_available'])
                    ]);
                }
            }
        }

        // Handle levels
        if ($request->has('levels')) {
            foreach ($request->levels as $levelData) {
                if (!empty($levelData['name'])) {
                    MenuVariant::create([
                        'menu_id' => $menu->id,
                        'name' => $levelData['name'],
                        'type' => 'level',
                        'price' => $levelData['price'],
                        'stock' => $levelData['stock'],
                        'is_available' => isset($levelData['is_available'])
                    ]);
                }
            }
        }

        // Handle addons
        if ($request->has('addons')) {
            foreach ($request->addons as $addonData) {
                if (!empty($addonData['name'])) {
                    MenuVariant::create([
                        'menu_id' => $menu->id,
                        'name' => $addonData['name'],
                        'type' => 'addon',
                        'price' => $addonData['price'],
                        'stock' => $addonData['stock'],
                        'is_available' => isset($addonData['is_available'])
                    ]);
                }
            }
        }

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        $categories = Category::orderBy('name')->get();
        $warungs = Warung::where('is_active', true)->orderBy('name')->get();
        
        // Load variant groups and addon groups with their items
        $menu->load(['variantGroups.variants', 'addonGroups.addons']);
        
        return view('menus.edit', compact('menu', 'categories', 'warungs'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'warung_id' => 'required_if:role,admin|exists:warungs,id',
            'stock' => 'required|integer|min:0',
            'is_available' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'variant_groups' => 'array',
            'variant_groups.*.name' => 'required|string|max:255',
            'variant_groups.*.type' => 'required|in:single,multiple',
            'variant_groups.*.is_required' => 'boolean',
            'variant_groups.*.min_selection' => 'integer|min:0',
            'variant_groups.*.max_selection' => 'integer|min:1|nullable',
            'variant_groups.*.variants' => 'array',
            'variant_groups.*.variants.*.name' => 'required|string|max:255',
            'variant_groups.*.variants.*.price' => 'required|numeric|min:0',
            'variant_groups.*.variants.*.stock' => 'required|integer|min:0',
            'addon_groups' => 'array',
            'addon_groups.*.name' => 'required|string|max:255',
            'addon_groups.*.type' => 'required|in:single,multiple',
            'addon_groups.*.is_required' => 'boolean',
            'addon_groups.*.min_selection' => 'integer|min:0',
            'addon_groups.*.max_selection' => 'integer|min:1|nullable',
            'addon_groups.*.addons' => 'array',
            'addon_groups.*.addons.*.name' => 'required|string|max:255',
            'addon_groups.*.addons.*.price' => 'required|numeric|min:0',
            'addon_groups.*.addons.*.stock' => 'required|integer|min:0'
        ]);

        $data = $request->except('image', 'variant_groups', 'addon_groups');

        if ($request->hasFile('image')) {
            if ($menu->image && file_exists(public_path('images/menus/' . $menu->image))) {
                unlink(public_path('images/menus/' . $menu->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/menus'), $imageName);
            $data['image'] = $imageName;
        }

        DB::transaction(function () use ($menu, $data, $request) {
            $menu->update($data);

            // Handle variant groups
            if ($request->has('variant_groups')) {
                // Delete existing variant groups
                $menu->variantGroups()->delete();
                
                foreach ($request->variant_groups as $groupData) {
                    if (!empty($groupData['name'])) {
                        $variantGroup = VariantGroup::create([
                            'menu_id' => $menu->id,
                            'name' => $groupData['name'],
                            'type' => $groupData['type'],
                            'is_required' => $groupData['is_required'] ?? false,
                            'min_selection' => $groupData['min_selection'] ?? 1,
                            'max_selection' => $groupData['max_selection'] ?? null
                        ]);

                        // Create variants for this group
                        if (isset($groupData['variants'])) {
                            foreach ($groupData['variants'] as $variantData) {
                                if (!empty($variantData['name'])) {
                                    Variant::create([
                                        'variant_group_id' => $variantGroup->id,
                                        'name' => $variantData['name'],
                                        'price' => $variantData['price'],
                                        'stock' => $variantData['stock'],
                                        'is_available' => true
                                    ]);
                                }
                            }
                        }
                    }
                }
            }

            // Handle addon groups
            if ($request->has('addon_groups')) {
                // Delete existing addon groups
                $menu->addonGroups()->delete();
                
                foreach ($request->addon_groups as $groupData) {
                    if (!empty($groupData['name'])) {
                        $addonGroup = AddonGroup::create([
                            'menu_id' => $menu->id,
                            'name' => $groupData['name'],
                            'type' => $groupData['type'],
                            'is_required' => $groupData['is_required'] ?? false,
                            'min_selection' => $groupData['min_selection'] ?? 0,
                            'max_selection' => $groupData['max_selection'] ?? null
                        ]);

                        // Create addons for this group
                        if (isset($groupData['addons'])) {
                            foreach ($groupData['addons'] as $addonData) {
                                if (!empty($addonData['name'])) {
                                    Addon::create([
                                        'addon_group_id' => $addonGroup->id,
                                        'name' => $addonData['name'],
                                        'price' => $addonData['price'],
                                        'stock' => $addonData['stock'],
                                        'is_available' => true
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
        });

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->image && file_exists(public_path('images/menus/' . $menu->image))) {
            unlink(public_path('images/menus/' . $menu->image));
        }

        $menu->delete();

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil dihapus!');
    }

    public function toggleAvailability(Menu $menu)
    {
        $menu->is_available = !$menu->is_available;
        $menu->save();

        $status = $menu->is_available ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('menus.index')
            ->with('success', "Menu berhasil {$status}!");
    }
}
