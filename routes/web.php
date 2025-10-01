<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

Route::get('/', function () {
    return redirect('/message');
});

Route::get('/message', [MessageController::class, 'index'])->name('index');
Route::post('/message', [MessageController::class, 'store'])->name('store');