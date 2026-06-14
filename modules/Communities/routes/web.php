<?php

use Illuminate\Support\Facades\Route;

Route::prefix('communities')->name('communities.')->group(function () {
    Route::get('/', fn () => view('communities::index'))->name('index');
});
