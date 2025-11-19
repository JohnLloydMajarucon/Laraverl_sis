<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\ProgramController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\SemesterController;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\AuthController;

// CRUD API Resources
Route::apiResource('students', StudentController::class);
Route::apiResource('programs', ProgramController::class);
Route::apiResource('departments', DepartmentController::class);
Route::apiResource('courses', CourseController::class);
Route::apiResource('enrollments', EnrollmentController::class);
Route::apiResource('semesters', SemesterController::class);
Route::apiResource('grades', GradeController::class);
Route::apiResource('payments', PaymentController::class);

// 🔍 Search Routes
Route::get('search/students/{keyword}', [StudentController::class, 'search']);
Route::get('search/courses/{keyword}', [CourseController::class, 'search']);
Route::get('search/programs/{keyword}', [ProgramController::class, 'search']);
Route::get('search/departments/{keyword}', [DepartmentController::class, 'search']);
Route::get('search/payments/{keyword}', [PaymentController::class, 'search']);

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);
});
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
      Route::get('/admin/dashboard', function () {
        return ['message' => 'Admin Secure Route'];
});
});