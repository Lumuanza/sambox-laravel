<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardChartsController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

//Route::middleware('auth')->get('/dashboard/charts-data', DashboardChartsController::class)->name('dashboard.charts-data');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

Route::middleware('auth')->get(
    '/dashboard/charts-data',
    [DashboardChartsController::class, 'data']
)->name('dashboard.charts-data');


    Route::resource('projects', ProjectController::class);
    Route::get('/history', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/projects/{project}/transactions', [TransactionController::class, 'store'])
        ->name('projects.transactions.store');
});

require __DIR__.'/auth.php';
