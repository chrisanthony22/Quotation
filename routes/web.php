<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QuotationController;
use Illuminate\Support\Facades\Route;

// No login for now. To protect these later, wrap them in:
// Route::middleware(['auth'])->group(function () { ... });
// (and add a named 'login' route first).

Route::get('/', fn () => redirect()->route('dashboard'));
Route::get('/dashboard', DashboardController::class)->name('dashboard');

Route::resource('clients', ClientController::class);
Route::resource('quotations', QuotationController::class);
Route::resource('projects', ProjectController::class);
