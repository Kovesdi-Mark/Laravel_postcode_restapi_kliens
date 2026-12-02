<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CountyController;
use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('layout');
})->name('home');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('show-login-form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/counties', [CountyController::class, 'index'])->name('counties.index');
Route::get('/counties/create', [CountyController::class, 'create'])->name('counties.create');
Route::get('/counties/{id}', [CountyController::class, 'show'])->name('counties.show');
Route::post('/counties', [CountyController::class, 'store'])->name('counties.store');
