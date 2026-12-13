<?php

use App\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Vehicle Search, Browsing & Interactive Integration Routes (Step 01)
|--------------------------------------------------------------------------
*/
Route::get('/vehicles/search', [HomeController::class, 'search'])->name('vehicles.search');
Route::get('/vehicles', [HomeController::class, 'browsePlaceholder'])->name('vehicles.index');
Route::get('/sell-your-vehicle', [HomeController::class, 'pagePlaceholder'])
    ->defaults('page', 'sell-vehicle')
    ->name('vehicles.create');
Route::get('/vehicles/{slug}', [HomeController::class, 'vehiclePlaceholder'])->name('vehicles.show');

Route::get('/compare', [HomeController::class, 'comparePlaceholder'])->name('compare.index');
Route::post('/compare/toggle', [HomeController::class, 'toggleCompare'])->name('compare.toggle');
Route::post('/favorites/toggle', [HomeController::class, 'toggleFavorite'])->name('favorites.toggle');

/*
|--------------------------------------------------------------------------
| Future Module & Informational Route Placeholders
|--------------------------------------------------------------------------
*/
Route::get('/ai-assistant', [HomeController::class, 'pagePlaceholder'])
    ->defaults('page', 'ai-assistant')
    ->name('ai-assistant.index');

Route::get('/about', [HomeController::class, 'pagePlaceholder'])
    ->defaults('page', 'about')
    ->name('pages.about');
Route::get('/contact', [HomeController::class, 'pagePlaceholder'])
    ->defaults('page', 'contact')
    ->name('pages.contact');
Route::get('/privacy-policy', [HomeController::class, 'pagePlaceholder'])
    ->defaults('page', 'privacy-policy')
    ->name('pages.privacy');
Route::get('/terms-and-conditions', [HomeController::class, 'pagePlaceholder'])
    ->defaults('page', 'terms')
    ->name('pages.terms');

Route::get('/auth/login-preview', [HomeController::class, 'pagePlaceholder'])
    ->defaults('page', 'login')
    ->name('auth.login');
Route::get('/auth/register-preview', [HomeController::class, 'pagePlaceholder'])
    ->defaults('page', 'register')
    ->name('auth.register');
