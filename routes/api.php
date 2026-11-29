<?php

use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\ClassroomController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\StudentAuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\TeacherController;
use App\Models\Admin;
use App\Models\Student;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function (): void {
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware(['auth:admin', 'token.type:'.Admin::class])->group(function (): void {
        Route::get('/me', [AdminAuthController::class, 'me']);
        Route::post('/logout', [AdminAuthController::class, 'logout']);

        Route::get('/teachers', [TeacherController::class, 'index']);
        Route::post('/teachers', [TeacherController::class, 'store']);

        Route::get('/classrooms', [ClassroomController::class, 'index']);
        Route::get('/classrooms/{classroom}', [ClassroomController::class, 'show']);
        Route::post('/classrooms', [ClassroomController::class, 'store']);

        Route::get('/students', [StudentController::class, 'index']);
        Route::get('/students/{student}', [StudentController::class, 'show']);
        Route::delete('/students/{student}', [StudentController::class, 'destroy']);

        Route::get('/courses', [CourseController::class, 'index']);
        Route::get('/courses/{course}', [CourseController::class, 'show']);
        Route::post('/courses', [CourseController::class, 'store']);
        Route::put('/courses/{course}', [CourseController::class, 'update']);
        Route::patch('/courses/{course}', [CourseController::class, 'update']);
        Route::delete('/courses/{course}', [CourseController::class, 'destroy']);

        Route::get('/enrollments', [EnrollmentController::class, 'index']);
        Route::patch('/enrollments/{enrollment}/complete', [EnrollmentController::class, 'complete']);
    });
});

Route::prefix('student')->group(function (): void {
    Route::post('/register', [StudentAuthController::class, 'register']);
    Route::post('/login', [StudentAuthController::class, 'login']);

    Route::middleware(['auth:student', 'token.type:'.Student::class])->group(function (): void {
        Route::get('/me', [StudentAuthController::class, 'me']);
        Route::post('/logout', [StudentAuthController::class, 'logout']);
        Route::post('/enrollments', [EnrollmentController::class, 'enroll']);
        Route::get('/enrollments', [EnrollmentController::class, 'myEnrollments']);
        Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'cancel']);
    });
});
