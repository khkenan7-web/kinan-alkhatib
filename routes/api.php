<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookCategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;


Route::apiResource('books', BookController::class);
Route::apiResource('authors', AuthorController::class);

Route::get('/authors/{author}/books', [AuthorController::class, 'books']);
Route::post('/authors/{author}/books', [AuthorController::class, 'storeBook']);
Route::get('/books/{book}/author', [BookController::class, 'author']);
Route::put('/books/{book}/author', [BookController::class, 'updateAuthor']);
Route::delete('/books/{book}/author', [BookController::class, 'removeAuthor']);
Route::apiResource('categories', CategoryController::class);


Route::get('/books/{id}/categories', [BookCategoryController::class, 'index']);
Route::post('/books/{id}/categories/attach', [BookCategoryController::class, 'attach']);
Route::delete('/books/{id}/categories/detach', [BookCategoryController::class, 'detach']);
Route::put('/books/{id}/categories/sync', [BookCategoryController::class, 'sync']);
Route::post('/books/{id}/categories/sync-without-detaching', [BookCategoryController::class, 'syncWithoutDetaching']);
Route::patch('/books/{id}/categories/toggle', [BookCategoryController::class, 'toggle']);