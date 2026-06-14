<?php

use Illuminate\Support\Facades\Route;
use Modules\Search\Http\Controllers\SearchController;

Route::prefix('records')->name('search.')->group(function () {
    Route::get('/search', [SearchController::class, 'landing'])->name('landing');
    Route::get('/search/api', [SearchController::class, 'search'])->name('api');
    Route::get('/search/fragment', [SearchController::class, 'fragment'])->name('fragment');
});
