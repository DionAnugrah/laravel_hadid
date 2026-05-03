<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MajorController;

Route::get('/', action: function (): View {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Route untuk manajemen data Student (Mahasiswa)
Route::prefix('students')->group(function () {
    Route::get('', [StudentController::class, 'index'])->name('students.index');
    Route::get('/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('', [StudentController::class, 'store'])->name('students.store');
    Route::get('/{id}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/{id}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
});

// Route untuk manajemen data Major (Jurusan)
Route::prefix('majors')->group(function () {
    Route::get('', [MajorController::class, 'index'])->name('majors.index');
    Route::get('/create', [MajorController::class, 'create'])->name('majors.create');
    Route::post('', [MajorController::class, 'store'])->name('majors.store');
    
    // INI YANG KURANG: Route untuk melihat detail (show)
    Route::get('/{id}', [MajorController::class, 'show'])->name('majors.show');
    
    Route::get('/{id}/edit', [MajorController::class, 'edit'])->name('majors.edit');
    Route::put('/{id}', [MajorController::class, 'update'])->name('majors.update');
    Route::delete('/{id}', [MajorController::class, 'destroy'])->name('majors.destroy');
});