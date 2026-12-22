<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FormsController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:15,1')->name('login.attempt');
});

Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [FormsController::class, 'index'])->name('home');

    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');

    // Session-authenticated JSON endpoints (share web session & CSRF protection)
    Route::prefix('api')->group(function () {
        Route::get('/patients/demo', [FormsController::class, 'demoPatients']);
        Route::get('/patients/{hospitalNumber}', [FormsController::class, 'lookupPatient'])
            ->where('hospitalNumber', '[^/]+');
        Route::post('/export/xlsx', [FormsController::class, 'exportXlsx']);
        Route::post('/audit/print', [FormsController::class, 'logPrint']);
    });

    Route::middleware(EnsureUserIsAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/staff', [AdminController::class, 'staffIndex'])->name('staff');
        Route::post('/staff', [AdminController::class, 'storeStaff'])->name('staff.store');
        Route::put('/staff/{user}', [AdminController::class, 'updateStaff'])->name('staff.update');
        Route::post('/staff/{user}/reset-password', [AdminController::class, 'resetPassword'])->name('staff.reset');
        Route::patch('/staff/{user}/toggle-active', [AdminController::class, 'toggleActive'])->name('staff.toggle');
        Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit');
    });
});
