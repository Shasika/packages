<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin SPA
|--------------------------------------------------------------------------
*/
Route::get('/admin/{any?}', function () {
    return view('admin');
})->where('any', '.*')->name('admin');

/*
|--------------------------------------------------------------------------
| Client SPA (catch-all — must be last)
|--------------------------------------------------------------------------
*/
Route::get('/{any?}', function () {
    return view('client');
})->where('any', '^(?!api).*$')->name('client');
