<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Support\Facades\Route;

/*
| REST API только для чтения. Все адреса начинаются с /api, ответы в формате JSON.
*/
Route::name('api.')->middleware('throttle:60,1')->group(function () {
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
});
