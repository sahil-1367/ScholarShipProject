<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Role-specific routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Student Routes
    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/apply', [\App\Http\Controllers\StudentController::class, 'apply'])->name('apply');
        Route::post('/apply', [\App\Http\Controllers\StudentController::class, 'submitApplication']);
        Route::get('/status', [\App\Http\Controllers\StudentController::class, 'status'])->name('status');
        Route::get('/download-latest', [\App\Http\Controllers\StudentController::class, 'downloadLatestPdf'])->name('download.latest');
        Route::get('/download/{id}', [\App\Http\Controllers\StudentController::class, 'downloadPdf'])->name('download.pdf');
    });

    // Institution Routes
    Route::middleware('role:institution')->prefix('institution')->name('institution.')->group(function () {
        Route::get('/verify', [\App\Http\Controllers\InstitutionController::class, 'verifyList'])->name('verify.list');
        Route::post('/verify/{id}', [\App\Http\Controllers\InstitutionController::class, 'processVerification'])->name('verify.process');
    });

    // State Authority Routes
    Route::middleware('role:state_authority')->prefix('state')->name('state.')->group(function () {
        Route::get('/approvals', [\App\Http\Controllers\StateAuthorityController::class, 'approvalList'])->name('approvals.list');
        Route::post('/approve/{id}', [\App\Http\Controllers\StateAuthorityController::class, 'processApproval'])->name('approve.process');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/help-support', function () {
        return view('help-support');
    })->name('help-support');
    Route::get('/notifications', function () {
        return view('notifications');
    })->name('notifications');
});

require __DIR__.'/auth.php';
