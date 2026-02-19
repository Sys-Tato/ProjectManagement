<?php

use Illuminate\Support\Facades\Route;
use App\Models\Quotation;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuotationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/target-profit', [DashboardController::class, 'updateTargetProfit'])->name('dashboard.updateTargetProfit');

Route::resource('quotations', QuotationController::class);
Route::post('quotations/{quotation}/payments', [QuotationController::class, 'storePayment'])->name('quotations.storePayment');