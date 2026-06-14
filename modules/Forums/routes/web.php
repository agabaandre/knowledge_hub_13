<?php

use Illuminate\Support\Facades\Route;

Route::prefix('forums')->name('forums.')->group(function () {
    Route::get('/', fn () => view('forums::index'))->name('index');
});
