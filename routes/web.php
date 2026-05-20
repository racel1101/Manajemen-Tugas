<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Redirect root → tasks
Route::get('/', fn() => redirect()->route('tasks.index'));

// Resource CRUD: tasks
Route::resource('tasks', TaskController::class);
