<?php

use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Settings\AppearanceController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'createLinkRequest'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'createResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:6,1')
        ->name('password.update');

    Route::get('/register', [AuthController::class, 'createRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/appearance', AppearanceController::class)->name('appearance.edit');
    Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::patch('/students/{student}/deactivate', [StudentController::class, 'deactivate'])->name('students.deactivate');
    Route::patch('/students/{student}/reactivate', [StudentController::class, 'reactivate'])->name('students.reactivate');

    Route::resource('courses', CourseController::class)->only(['index', 'create', 'store', 'update']);
    Route::patch('/courses/{course}/archive', [CourseController::class, 'archive'])->name('courses.archive');
    Route::patch('/courses/{course}/restore', [CourseController::class, 'restore'])->name('courses.restore');
    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store', 'update']);
    Route::patch('/enrollments/{enrollment}/archive', [EnrollmentController::class, 'archive'])->name('enrollments.archive');
    Route::patch('/enrollments/{enrollment}/restore', [EnrollmentController::class, 'restore'])->name('enrollments.restore');
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::post('/certificates/bulk-print', [CertificateController::class, 'printSelected'])->name('certificates.bulk-print');
    Route::patch('/certificates/bulk-revoke', [CertificateController::class, 'revokeSelected'])->name('certificates.bulk-revoke');
    Route::patch('/certificates/{certificate}/archive', [CertificateController::class, 'archive'])->name('certificates.archive');
    Route::patch('/certificates/{certificate}/restore', [CertificateController::class, 'restore'])->name('certificates.restore');
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::post('/enrollments/{enrollment}/certificate', [CertificateController::class, 'store'])->name('certificates.store');
});
