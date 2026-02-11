<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Protected Routes (Harus Login)
Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Data Siswa
    Route::resource('students', StudentController::class);
    Route::get('/students/export/excel', [StudentController::class, 'exportExcel'])->name('students.export.excel');
    
    // Kelola Nilai
    Route::resource('grades', GradeController::class);

    
    // Perkembangan Siswa (PS)
    Route::resource('academic', AcademicController::class);
    
    // Kelola Prestasi
    Route::resource('achievements', AchievementController::class);
    
    // Ekstrakurikuler
    Route::resource('extracurricular', ExtracurricularController::class);
    
    // Laporan & Cetak
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/students', [ReportController::class, 'index'])->name('reports.students');
    Route::get('/reports/achievements', [ReportController::class, 'achievements'])->name('reports.achievements');
    Route::get('/reports/student/{id}', [ReportController::class, 'studentReport'])->name('reports.student');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    
    // Pengaturan
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::middleware(['auth:staff']);

    Route::get('/settings', [SettingController::class, 'index'])
        ->name('settings.index');

    Route::put('/settings/appearance', [SettingController::class, 'updateAppearance'])
        ->name('settings.appearance');

    Route::put('/settings/school', [SettingController::class, 'updateSchool'])
        ->name('settings.school');

});

