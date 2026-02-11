<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $featuredProducts = \App\Models\Product::where('is_active', true)
        ->latest()
        ->take(4)
        ->get();

    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        'featuredProducts' => $featuredProducts,
    ]);
});

Route::get('/dashboard', function () {
    // Fetch product statistics for the dashboard
    $totalProducts = \App\Models\Product::count();
    $activeProducts = \App\Models\Product::where('is_active', true)->count();
    $totalStock = \App\Models\Product::sum('stock');
    $totalValue = \App\Models\Product::sum(\Illuminate\Support\Facades\DB::raw('price * stock'));
    $recentProducts = \App\Models\Product::latest()->take(5)->get();

    return Inertia::render('Dashboard', [
        'stats' => [
            'totalProducts' => $totalProducts,
            'activeProducts' => $activeProducts,
            'totalStock' => $totalStock,
            'totalValue' => $totalValue ?: 0,
        ],
        'recentProducts' => $recentProducts,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Product routes
    Route::resource('products', ProductController::class);
});

require __DIR__.'/auth.php';
