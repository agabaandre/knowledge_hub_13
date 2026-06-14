<?php

use Illuminate\Support\Facades\Route;
use Modules\Publications\Http\Controllers\PublicationController;

Route::prefix('publications')->name('publications.')->group(function () {
    Route::get('/', [PublicationController::class, 'index'])->name('index');
    Route::get('/{slug}', [PublicationController::class, 'show'])->name('show');
    Route::post('/{id}/documents', [PublicationController::class, 'uploadDocument'])->name('documents.upload');
    Route::post('/', [PublicationController::class, 'store'])->name('store');
});
