<?php

namespace App\Http\Controllers;

use App\Models\Warung;
use App\Models\Menu;
use App\Models\Category;

class LandingController extends Controller
{
    public function index()
    {
        // Get active warungs with their menus
        $warungs = Warung::with(['menus' => function($query) {
                $query->where('is_available', true)
                      ->with('category')
                      ->take(4); // Limit menus per warung for performance
            }])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Get featured menus across all warungs
        $featuredMenus = Menu::with(['warung', 'category'])
            ->where('is_available', true)
            ->inRandomOrder()
            ->take(8) // Show 8 random featured menus
            ->get();

        // Get categories for filtering
        $categories = Category::orderBy('name')->get();

        return view('landing', compact('warungs', 'featuredMenus', 'categories'));
    }

    /**
     * Format price to Indonesian format
     */
    private function formatPrice($price)
    {
        return 'Rp ' . number_format($price, 0, ',', '.');
    }
}
