<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\AiSettingsController;
use Modules\Admin\Http\Controllers\DashboardController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/ai-settings', [AiSettingsController::class, 'edit'])->name('ai-settings.edit');
    Route::put('/ai-settings', [AiSettingsController::class, 'update'])->name('ai-settings.update');
});
