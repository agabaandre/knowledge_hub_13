<?php

use App\Http\Controllers\HubMediaController;
use Illuminate\Support\Facades\Route;

Route::get('hub-media/{path}', [HubMediaController::class, 'show'])
    ->where('path', '.*')
    ->name('hub.media');

Route::get('/faqs', fn () => view('pages.faqs'))->name('faqs.index');
Route::get('/health-topics', fn () => view('pages.health-topics'))->name('health-topics.index');
Route::get('/countries', fn () => view('pages.countries'))->name('countries.index');
Route::get('/courses', fn () => view('pages.courses'))->name('courses.index');
Route::get('/publications/request-content', fn () => view('pages.content-request'))->name('content-request');
