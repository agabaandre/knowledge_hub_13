<?php

use Illuminate\Support\Facades\Route;

Route::prefix('ai')->name('ai.')->group(function () {
    Route::get('/health', fn () => response()->json(['module' => 'AI_Processing', 'status' => 'ok']))->name('health');
});
