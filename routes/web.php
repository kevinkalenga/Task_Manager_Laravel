<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// 1er index(la methode) et 2e index nom de la route
Route::get('/', [TaskController::class, 'index'])->name('index');
Route::get('/tache/creer', [TaskController::class, 'create'])->name('create');
