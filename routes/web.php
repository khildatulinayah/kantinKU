<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WarungController;
use App\Http\Controllers\MenuVariantController;
use App\Http\Controllers\Api\MenuController as ApiMenuController;
use App\Http\Controllers\Api\CartController as ApiCartController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\AddonController;
use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Warung browsing for siswa
    Route::get('/warungs', [WarungController::class, 'browse'])->name('warungs.browse');
    Route::get('/warungs/{warung}', [WarungController::class, 'show'])->name('warungs.show');
    
    Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
    Route::post('/menus/{menu}/add-to-cart', [OrderController::class, 'addToCart'])->name('orders.addToCart');
    Route::post('/orders/add-to-cart-with-variant', [OrderController::class, 'addToCartWithVariant'])->name('orders.addToCartWithVariant');
    
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('/orders/update-cart', [OrderController::class, 'updateCart'])->name('orders.updateCart');
    Route::post('/orders/remove-from-cart', [OrderController::class, 'removeFromCart'])->name('orders.removeFromCart');
    Route::post('/orders/clear-cart', [OrderController::class, 'clearCart'])->name('orders.clearCart');
    
    // API Routes for Menu, Cart, Variants, and Addons
    Route::prefix('api')->group(function () {
        // Menu API
        Route::get('/menus/{menu}', [ApiMenuController::class, 'show']);
        Route::post('/menus/{menu}/add-to-cart', [ApiCartController::class, 'add']);
        Route::post('/menus/{menu}/calculate-price', [ApiMenuController::class, 'calculatePrice']);
        
        // Cart API
        Route::get('/cart', [ApiCartController::class, 'index']);
        Route::put('/cart', [ApiCartController::class, 'update']);
        Route::delete('/cart', [ApiCartController::class, 'remove']);
        Route::delete('/cart/clear', [ApiCartController::class, 'clear']);
        Route::get('/cart/count', [ApiCartController::class, 'count']);
        
        // Variant Management API (for penjual/admin)
        Route::get('/menus/{menu}/variants', [VariantController::class, 'index']);
        Route::post('/menus/{menu}/variants', [VariantController::class, 'store']);
        Route::put('/menus/{menu}/variants/{variantGroup}', [VariantController::class, 'update']);
        Route::delete('/menus/{menu}/variants/{variantGroup}', [VariantController::class, 'destroy']);
        Route::put('/menus/{menu}/variants/{variantGroup}/variants/{variant}', [VariantController::class, 'updateVariant']);
        Route::delete('/menus/{menu}/variants/{variantGroup}/variants/{variant}', [VariantController::class, 'destroyVariant']);
        
        // Addon Management API (for penjual/admin)
        Route::get('/menus/{menu}/addons', [AddonController::class, 'index']);
        Route::post('/menus/{menu}/addons', [AddonController::class, 'store']);
        Route::put('/menus/{menu}/addons/{addonGroup}', [AddonController::class, 'update']);
        Route::delete('/menus/{menu}/addons/{addonGroup}', [AddonController::class, 'destroy']);
        Route::put('/menus/{menu}/addons/{addonGroup}/addons/{addon}', [AddonController::class, 'updateAddon']);
        Route::delete('/menus/{menu}/addons/{addonGroup}/addons/{addon}', [AddonController::class, 'destroyAddon']);
    });
});

Route::middleware(['auth', 'role:penjual,admin'])->group(function () {
    Route::get('/menus/create', [MenuController::class, 'create'])->name('menus.create');
    Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
    Route::get('/menus/{menu}/edit', [MenuController::class, 'edit'])->name('menus.edit');
    Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
    Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
    Route::post('/menus/{menu}/toggle', [MenuController::class, 'toggleAvailability'])->name('menus.toggle');
    
    // Menu Variants
    Route::get('/menus/{menu}/variants/create', [MenuVariantController::class, 'create'])->name('menu_variants.create');
    Route::post('/menus/{menu}/variants', [MenuVariantController::class, 'store'])->name('menu_variants.store');
    Route::get('/menu-variants/{menuVariant}/edit', [MenuVariantController::class, 'edit'])->name('menu_variants.edit');
    Route::put('/menu-variants/{menuVariant}', [MenuVariantController::class, 'update'])->name('menu_variants.update');
    Route::delete('/menu-variants/{menuVariant}', [MenuVariantController::class, 'destroy'])->name('menu_variants.destroy');
    Route::post('/menu-variants/{menuVariant}/toggle', [MenuVariantController::class, 'toggleAvailability'])->name('menu_variants.toggle');
    
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

// Warung management for admin only
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/warungs', [WarungController::class, 'index'])->name('warungs.index');
    Route::get('/admin/warungs/create', [WarungController::class, 'create'])->name('warungs.create');
    Route::post('/admin/warungs', [WarungController::class, 'store'])->name('warungs.store');
    Route::get('/admin/warungs/{warung}/edit', [WarungController::class, 'edit'])->name('warungs.edit');
    Route::put('/admin/warungs/{warung}', [WarungController::class, 'update'])->name('warungs.update');
    Route::delete('/admin/warungs/{warung}', [WarungController::class, 'destroy'])->name('warungs.destroy');
    Route::post('/admin/warungs/{warung}/toggle', [WarungController::class, 'toggleStatus'])->name('warungs.toggle');
});
