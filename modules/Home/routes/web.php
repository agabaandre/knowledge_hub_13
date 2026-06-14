<?php

use Illuminate\Support\Facades\Route;
use Modules\Home\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home/top-searches-page', [HomeController::class, 'topSearchesPage'])->name('home.top-searches-page');
