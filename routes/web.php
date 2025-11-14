<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

Route::get('/', [BlogController::class, 'home']);
Route::get('/home', [BlogController::class, 'home']);
Route::get('/about', [BlogController::class, 'about']);
Route::get('/post/{id}', [BlogController::class, 'show']);