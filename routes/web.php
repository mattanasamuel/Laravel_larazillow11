<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;
/*
Route::get('/', function () {
    //return view('app');
    return inertia('Index/Index');
}); */

Route::get('/', [IndexController::class, 'index']);

Route::get('/logout', [IndexController::class, 'index']);

Route::get('/show', [IndexController::class, 'show']);

Route::resource('listing', ListingController::class)->only(['create', 'store', 'edit', 'update', 'destroy'])
    ->middleware('auth');

Route::resource('listing', ListingController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);



Route::get('login', [AuthController::class, 'vwLogin'])->name('login.view');
//il middleware auth ottiene l'url della post (cerca il nome login), ma poi fa una get, essendo lo stesso url
//solo con un metodo diverso, funziona ugualmente

Route::post('login', [AuthController::class, 'login'])->name('login');

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('register', [AuthController::class, 'vwRegister'])->name('register.view');

Route::post('register', [AuthController::class, 'register'])->name('register');
