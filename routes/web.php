<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Illuminate\Http\Request;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', fn() => Inertia::render('Dashboard'))->name('dashboard');

    // 👇 Add frontend pages for your modules
    Route::get('/products', fn() => Inertia::render('Products'))->name('products');
    Route::get('/products/{id}', fn($id) => Inertia::render('products/Show', ['productId' => $id]))->name('products.show');

    Route::get('/customers', fn() => Inertia::render('customers/Index'))->name('customers.index');
    Route::get('/invoices', fn() => Inertia::render('invoices/Index'))->name('invoices.index');
});

Route::get('/whoami', function (Request $request) {
    return $request->user();
});



require __DIR__ . '/settings.php';
