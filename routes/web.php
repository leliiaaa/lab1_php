<?php

declare(strict_types=1);

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/health', [ExchangeController::class, 'health'])->name('health');
Route::get('/exchanges/stats', [ExchangeController::class, 'stats'])->name('exchanges.stats');

Route::resource('books', BookController::class);
Route::resource('categories', CategoryController::class);
Route::resource('tags', TagController::class);
