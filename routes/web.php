<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\InvoiceController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('vehicles', VehicleController::class);
Route::resource('service-orders', ServiceOrderController::class);
Route::resource('inventory', InventoryController::class)->only(['index','store','update','destroy']);
Route::resource('invoices', InvoiceController::class)->only(['index','show','create','store']);

Route::post('/service-orders/{id}/complete', [ServiceOrderController::class, 'complete'])->name('service-orders.complete');
Route::post('/service-orders/{id}/invoice', [ServiceOrderController::class, 'createInvoice'])->name('service-orders.create-invoice');
