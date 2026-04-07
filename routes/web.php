<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\WorkLogController;
use Illuminate\Support\Facades\Route;

// ─── Auth ────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Authenticated ────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Funcionário: bater ponto ──────────────────────────────────────────────
    Route::post('/work-log/clock', [WorkLogController::class, 'clock'])
        ->name('work-log.clock')
        ->middleware('role:employee');

    Route::get('/work-log/history', [WorkLogController::class, 'history'])
        ->name('work-log.history')
        ->middleware('role:employee');

    // ── Gestor: funcionários ──────────────────────────────────────────────────
    Route::resource('employees', EmployeeController::class)
        ->middleware('role:hr_manager');

    // ── Gestor: registros de ponto ────────────────────────────────────────────
    Route::get('/work-logs', [WorkLogController::class, 'index'])
        ->name('work-logs.index')
        ->middleware('role:hr_manager');

    Route::put('/work-logs/{workLog}', [WorkLogController::class, 'update'])
        ->name('work-logs.update')
        ->middleware('role:hr_manager');

    // ── Exportações ───────────────────────────────────────────────────────────
    Route::get('/work-logs/export/csv', [WorkLogController::class, 'exportCsv'])
        ->name('work-logs.export.csv')
        ->middleware('role:hr_manager');

    Route::get('/work-logs/export/pdf', [WorkLogController::class, 'exportPdf'])
        ->name('work-logs.export.pdf')
        ->middleware('role:hr_manager');
});
