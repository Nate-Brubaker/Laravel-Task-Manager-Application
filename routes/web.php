<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::redirect('/','/tasks');
Route::patch('tasks/{task}/toggle',[TaskController::class,'toggle'])->name('tasks.toggle');
Route::resource('tasks',TaskController::class)->except('show');