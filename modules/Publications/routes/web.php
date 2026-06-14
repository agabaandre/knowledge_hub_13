<?php

use Illuminate\Support\Facades\Route;
use Modules\Publications\Http\Controllers\PublicationController;

Route::prefix('publications')->name('publications.')->group(function () {
    Route::get('/', [PublicationController::class, 'index'])->name('index');
    Route::post('/', [PublicationController::class, 'store'])->name('store');
    Route::post('/{id}/documents', [PublicationController::class, 'uploadDocument'])->name('documents.upload');
});

Route::prefix('records')->name('publications.')->group(function () {
    Route::get('/resource/{slug}', [PublicationController::class, 'show'])->name('resource');
});
