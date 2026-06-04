<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuVariantController extends Controller
{
    public function create(Menu $menu)
    {
        $this->authorize('update', $menu);
        
        return view('menu_variants.create', compact('menu'));
    }

    public function store(Request $request, Menu $menu)
    {
        $this->authorize('update', $menu);

        $request->validate([
            'variants' => 'required|array|min:1',
            'variants.*.name' => 'required|string|max:255',
            'variants.*.type' => 'required|in:size,flavor,topping',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock' => 'required|integer|min:0',
            'variants.*.is_available' => 'boolean'
        ]);

        foreach ($request->variants as $variant) {
            MenuVariant::create([
                'menu_id' => $menu->id,
                'name' => $variant['name'],
                'type' => $variant['type'],
                'price' => $variant['price'],
                'stock' => $variant['stock'],
                'is_available' => $variant['is_available'] ?? true
            ]);
        }

        return redirect()->route('menus.show', $menu)
            ->with('success', 'Varian berhasil ditambahkan!');
    }

    public function edit(MenuVariant $menuVariant)
    {
        $menu = $menuVariant->menu;
        $this->authorize('update', $menu);

        return view('menu_variants.edit', compact('menuVariant', 'menu'));
    }

    public function update(Request $request, MenuVariant $menuVariant)
    {
        $menu = $menuVariant->menu;
        $this->authorize('update', $menu);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:size,flavor,topping',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_available' => 'boolean'
        ]);

        $menuVariant->update($request->all());

        return redirect()->route('menus.show', $menu)
            ->with('success', 'Varian berhasil diperbarui!');
    }

    public function destroy(MenuVariant $menuVariant)
    {
        $menu = $menuVariant->menu;
        $this->authorize('update', $menu);

        $menuVariant->delete();

        return redirect()->route('menus.show', $menu)
            ->with('success', 'Varian berhasil dihapus!');
    }

    public function toggleAvailability(MenuVariant $menuVariant)
    {
        $menu = $menuVariant->menu;
        $this->authorize('update', $menu);

        $menuVariant->is_available = !$menuVariant->is_available;
        $menuVariant->save();

        return redirect()->back()
            ->with('success', 'Status ketersediaan varian diperbarui!');
    }
}
