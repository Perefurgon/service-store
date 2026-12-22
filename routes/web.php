<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Публичная часть
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/services', [CatalogController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [CatalogController::class, 'show'])->name('services.show');
Route::get('/categories/{category:slug}', [CatalogController::class, 'category'])->name('categories.show');

// Статические страницы: контроллер не нужен
Route::view('/about', 'pages.about')->name('about');
Route::view('/faq', 'pages.faq')->name('faq');
Route::view('/privacy', 'pages.privacy')->name('privacy');

Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
Route::post('/feedback', [FeedbackController::class, 'store'])->middleware('throttle:10,1')->name('feedback.store');

Route::post('/theme', ThemeController::class)->name('theme');

/*
|--------------------------------------------------------------------------
| Регистрация и вход
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:20,1');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:20,1');
});

/*
|--------------------------------------------------------------------------
| Личный кабинет
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/services/{service:slug}/favorite', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    Route::post('/services/{service:slug}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

/*
|--------------------------------------------------------------------------
| Админка: только для роли ROLE_ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('services', Admin\ServiceController::class)->except('show');
    Route::post('/services/{service}/screenshots', [Admin\ScreenshotController::class, 'store'])->name('screenshots.store');
    Route::delete('/screenshots/{screenshot}', [Admin\ScreenshotController::class, 'destroy'])->name('screenshots.destroy');

    Route::resource('categories', Admin\CategoryController::class)->except(['show', 'create']);
    Route::resource('tags', Admin\TagController::class)->except(['show', 'create']);

    Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/visibility', [Admin\ReviewController::class, 'toggle'])->name('reviews.toggle');

    Route::get('/feedback', [Admin\FeedbackController::class, 'index'])->name('feedback.index');
    Route::patch('/feedback/{feedback}', [Admin\FeedbackController::class, 'update'])->name('feedback.update');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/enabled', [Admin\UserController::class, 'toggleEnabled'])->name('users.enabled');
    Route::patch('/users/{user}/admin', [Admin\UserController::class, 'toggleAdmin'])->name('users.admin');
});

// Несуществующий адрес: страница 404 в общем оформлении и с меню вошедшего пользователя
Route::fallback(fn () => abort(404));
