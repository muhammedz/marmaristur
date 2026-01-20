<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TourController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\LanguageController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        Route::resource('tours', TourController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('bookings', BookingController::class)->only(['index', 'show', 'update']);
        Route::get('/bookings/export', [BookingController::class, 'export'])->name('bookings.export');
        Route::resource('pages', PageController::class);
        
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        
        Route::resource('languages', LanguageController::class)->except(['show', 'create', 'edit']);
        Route::patch('/languages/{language}/toggle', [LanguageController::class, 'toggleActive'])->name('languages.toggle');
        Route::post('/languages/order', [LanguageController::class, 'updateOrder'])->name('languages.order');
    });
