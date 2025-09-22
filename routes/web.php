<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SwaggerController;

Route::get('/', function () {
    return view('welcome');
});

// Добавляем маршрут для Swagger UI
Route::get('/api/docs', [SwaggerController::class, 'index'])->name('api.documentation');
