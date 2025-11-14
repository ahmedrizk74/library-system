<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\bookUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';
Route::middleware(['auth:sanctum'])->group(function(){
Route::apiResource('/profile',ProfileController::class);
  Route::post('/books/{bookId}/buy', [bookUserController::class, 'buy']);
    Route::get('/books/users-count', [bookUserController::class, 'booksWithUserCount']);
    Route::get('/users/books', [bookUserController::class, 'usersWithBooks']);
    Route::get('/books/top', [bookUserController::class, 'topBook']);
    Route::get('/users/purchase-count', [bookUserController::class, 'userPurchaseCount']);});



Route::middleware(['auth:sanctum','isAdmin'])->group(function(){
Route::apiResource('/category',CategoryController::class);
Route::apiResource('/books',BookController::class);
});