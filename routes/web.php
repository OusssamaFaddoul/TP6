<?php

use App\Http\Controllers\AnnonceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/annonces/dashboard', [AnnonceController::class, 'dashboard'])
    ->name('annonces.dashboard');

Route::resource('annonces', AnnonceController::class);