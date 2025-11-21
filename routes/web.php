<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'dashboard'])->name('dashboard');
Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');
Route::resource('todos', TodoController::class)->except(['index']);