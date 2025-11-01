<?php

use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\InvoiceController;
use App\Http\Controllers\API\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// You will define your other protected routes here
Route::middleware('auth:sanctum')->group(function () {
    // Product CRUD
    Route::apiResource('products', ProductController::class);
    Route::get('products-low-stock', [ProductController::class, 'lowStock']);

    // Customer CRUD
    Route::apiResource('customers', CustomerController::class);

    // Invoice API
    Route::post('invoices', [InvoiceController::class, 'store']);
    Route::get('invoices', [InvoiceController::class, 'index']);
    Route::get('invoices/{invoice}', [InvoiceController::class, 'show']);

    // Usef Info
    Route::get('/user', function () {
        return response()->json([
            'user' => Auth::user(),
            'appName' => Config::get('app.name'),
        ]);
    })->middleware('auth:sanctum');

});
