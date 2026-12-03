<?php

use App\Http\Controllers\GreetingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GreetingController::class, 'show'])->name('greeting.show');
Route::post('/greeting', [GreetingController::class, 'store'])->name('greeting.store');
