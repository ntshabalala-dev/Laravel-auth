<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NinjaController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('guest')
    ->controller(AuthController::class)
    ->group(function () {
        Route::get('/register', 'showRegister')->name('show.register');
        Route::get('/login', 'showLogin')->name('show.login');
        Route::post('/register', 'register')->name('register');
        Route::post('/login', 'login')->name('login');
});

// redirect user to the login page if they are not authenticated (Ex user inserts {base url}/ninjas/create)
Route::middleware('auth')
    ->controller(NinjaController::class)
    ->group(function () {
        Route::get('/ninjas/create', 'create')->name('ninjas.create');
        Route::get('/ninjas/{ninja}', 'show')->name('ninjas.show');
        Route::post('/ninjas', 'store')->name('ninjas.store');
        Route::delete('/ninjas/{ninja}', 'destroy')->name('ninjas.destroy');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/ninjas', [NinjaController::class, 'index'])->name('ninjas.index');