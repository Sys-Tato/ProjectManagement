<?php

use Illuminate\Support\Facades\Route;
use App\Models\Quotation;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuotationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('quotations', QuotationController::class);