<?php

use App\Http\Controllers\FormsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FormsController::class, 'index'])->name('home');
