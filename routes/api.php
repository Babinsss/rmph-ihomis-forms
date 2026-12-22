<?php

use App\Http\Controllers\FormsController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [FormsController::class, 'health']);
Route::get('/patients/demo', [FormsController::class, 'demoPatients']);
Route::get('/patients/{hospitalNumber}', [FormsController::class, 'lookupPatient'])
    ->where('hospitalNumber', '[^/]+');
Route::post('/export/xlsx', [FormsController::class, 'exportXlsx']);
