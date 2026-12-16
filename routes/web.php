<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;
/*
Route::get('/', function () {
    //return view('app');
    return inertia('Index/Index');
}); */

Route::get('/', [ListingController::class, 'index']);
Route::get('/show', [IndexController::class, 'show']);

Route::resource('listing', ListingController::class);

Route::get('login', [AuthController::class, 'create'])->name('login');

Route::get('login', [AuthController::class, 'create'])->name('login');
