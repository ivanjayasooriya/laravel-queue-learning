<?php

use App\Http\Controllers\QueueTaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [QueueTaskController::class, 'index'])->name('queue-demo.index');
Route::post('/tasks', [QueueTaskController::class, 'store'])->name('queue-demo.store');
Route::post('/tasks/{task}/retry', [QueueTaskController::class, 'retry'])->name('queue-demo.retry');
