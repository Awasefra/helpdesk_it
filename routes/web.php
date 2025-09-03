<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::prefix('auth')
    ->controller(AuthController::class)
    ->middleware('guest')
    ->group(function () {
        Route::get('sign-in', 'index')->name('login');
        Route::post('sign-in', 'authenticate')->name('authenticate');
    });

Route::redirect('/', '/auth/sign-in');

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('home', fn() => view('dashboard.index'))->name('home');
});
