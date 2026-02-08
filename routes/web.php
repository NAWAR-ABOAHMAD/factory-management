<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LanguageController;
use App\Http\Middleware\IdentifyTenant;

// Apply tenant identification middleware to all routes
Route::middleware([IdentifyTenant::class])->group(function () {
    // Public routes
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
    Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    // Dashboard redirects to Filament admin panel
    Route::get('/dashboard', function () {
        return redirect('/admin');
    })->name('dashboard');

    Route::resource('raw-materials', RawMaterialController::class);
    Route::get('/raw-materials/{rawMaterial}/movements', [RawMaterialController::class, 'show'])->name('raw-materials.show');
    Route::get('/raw-materials/{rawMaterial}/movements/add', [RawMaterialController::class, 'createMovement'])->name('raw-materials.movements.create');
    Route::post('/raw-materials/{rawMaterial}/movements', [RawMaterialController::class, 'storeMovement'])->name('raw-materials.movements.store');

    Route::resource('products', ProductController::class);
    Route::get('/products/{product}/materials', [ProductController::class, 'materials'])->name('products.materials');
    Route::get('/products/{product}/materials/add', [ProductController::class, 'createMaterial'])->name('products.materials.create');
    Route::post('/products/{product}/materials', [ProductController::class, 'storeMaterial'])->name('products.materials.store');
    Route::delete('/products/{product}/materials/{material}', [ProductController::class, 'destroyMaterial'])->name('products.materials.destroy');

    Route::prefix('production')->name('production.')->group(function () {
        Route::get('/plan', [ProductionController::class, 'plan'])->name('plan');
        Route::post('/plan', [ProductionController::class, 'storePlan'])->name('plan.store');
        Route::get('/track', [ProductionController::class, 'track'])->name('track');
    });

    Route::resource('orders', OrderController::class);
});
}); // Close IdentifyTenant middleware group
