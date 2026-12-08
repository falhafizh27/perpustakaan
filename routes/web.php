<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'dashboard'])->name('home');
Route::get('/dashboard', [BookController::class, 'dashboard'])->name('dashboard');
Route::resource('books', BookController::class)->except(['show']);
