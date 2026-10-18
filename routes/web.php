<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\IdentifyTenant;
use App\Support\AuthRedirect;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware([IdentifyTenant::class])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/t/{tenantKey}', [HomeController::class, 'tenantPreview'])
        ->middleware('throttle:60,1')
        ->where('tenantKey', '[a-zA-Z0-9._-]+')
        ->name('tenant.preview');
    Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
    Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
        Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:5,1');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
        Route::get('/dashboard', function () {
            return Inertia::location(AuthRedirect::panelUrl(auth()->user()));
        })->name('dashboard');

        Route::middleware('factory.member')->group(function () {
            foreach (['raw-materials', 'products', 'orders', 'production'] as $prefix) {
                Route::any($prefix.'/{any?}', fn () => redirect('/factory'))
                    ->where('any', '.*');
            }
        });
    });
});
