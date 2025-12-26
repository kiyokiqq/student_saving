<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| MVP: Студенти → економія
| Трафік → користь → гроші
*/

// Головна сторінка
Route::get('/', [HomeController::class, 'index'])->name('home');

// Список усіх статей (блог)
Route::get('/blog', [PostController::class, 'index'])->name('posts.index');

// Окрема стаття
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('posts.show');

// Статті по категорії
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

