<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

});

Route::middleware(['web', 'auth'])
    ->group(function () {

    });





Route::middleware(['web', 'auth'])
    ->group(function () {
        Route::resource('posts', App\Http\Controllers\PostController::class);
    });
