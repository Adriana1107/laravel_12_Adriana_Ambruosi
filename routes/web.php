<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;



Route::get('/', [PublicController::class, 'welcome'])->name('home');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');


Route::get('/articles/edit/{article}', [ArticleController::class, 'edit'])->name('articles.edit');
Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');


Route::get('/Tags/create', [TagController::class, 'create'])->name('Tags.create');
Route::post('/Tags', [TagController::class, 'store'])->name('Tags.store');
Route::get('/Tags/index', [TagController::class, 'index'])->name('Tags.index');
Route::get('/Tags/show/{Tag}', [TagController::class, 'show'])->name('Tags.show');