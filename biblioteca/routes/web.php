<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\HomeController;

Route::get('/', HomeController::class)->name('home');

Route::view('/about', 'about')->name('about');

Route::permanentRedirect('/libros', '/books');

Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');

Route::get('/books/{book}', [BookController::class, 'show'])
    ->name('books.show');

Route::get('/genres/{genre:slug}', [GenreController::class, 'show'])
    ->name('genres.show');
