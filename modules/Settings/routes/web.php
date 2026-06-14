<?php

use Illuminate\Support\Facades\Route;

Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/health', fn () => response()->json(['module' => 'Settings', 'status' => 'ok']))->name('health');
});
