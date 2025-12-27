<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Основні сторінки: головна, блог, категорії, профіль, dashboard
*/

// Головна сторінка
Route::get('/', [HomeController::class, 'index'])->name('home');

// Список усіх статей (Блог)
Route::get('/blog', [PostController::class, 'index'])->name('posts.index');

// Окрема стаття
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('posts.show');

// Сторінки категорій
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// Dashboard (тільки для авторизованих і підтверджених користувачів)
// Middleware прописаний всередині контролера
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// Профіль (тільки для авторизованих)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Підключення маршрутизації авторизації (login, register, logout)
require __DIR__.'/auth.php';
