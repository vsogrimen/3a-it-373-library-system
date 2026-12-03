<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return '<h1>Hello from IT 373</h1>';
});

Route::get('/books/{id}', function ($id) {
    return 'You asked for book number ' . $id;
});

Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');
