<?php

use App\Http\Controllers\FormsController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [FormsController::class, 'health']);
