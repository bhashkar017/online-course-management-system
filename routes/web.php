<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\DiscussionController;

// Global Root Landing Page
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::post('/contact', [AuthController::class, 'handleFeedback'])->name('contact.submit');

// 1. Authentication Routes (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Forgot Password OTP flow
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->name('password.email');
    
    Route::get('/forgot-password/otp', [AuthController::class, 'showOtpForm'])->name('password.otp');
    Route::post('/forgot-password/otp', [AuthController::class, 'verifyOtp']);
    
    Route::get('/forgot-password/reset', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/forgot-password/reset', [AuthController::class, 'resetPassword'])->name('password.update');
});


// 2. Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 3. Discussion Forums (Common for enrolled/teaching users)
    Route::post('/courses/{course}/discussion', [DiscussionController::class, 'store'])->name('discussion.store');

    // 4. Admin Routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/admin/users', [AdminController::class, 'createUser'])->name('admin.users.store');
        Route::post('/admin/users/{user}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
        
        Route::get('/admin/courses', [AdminController::class, 'courses'])->name('admin.courses');
        Route::post('/admin/courses', [AdminController::class, 'createCourse'])->name('admin.courses.store');
        Route::post('/admin/courses/{course}/delete', [AdminController::class, 'deleteCourse'])->name('admin.courses.delete');
    });

    // 5. Professor Routes
    Route::middleware('role:professor')->group(function () {
        Route::get('/professor/courses', [CourseController::class, 'professorCourses'])->name('professor.courses');
        Route::post('/professor/courses', [CourseController::class, 'storeCourse'])->name('professor.courses.store');
        Route::get('/professor/courses/{course}', [CourseController::class, 'showProfessorCourse'])->name('professor.courses.show');
        
        Route::post('/professor/courses/{course}/lessons', [LessonController::class, 'store'])->name('lessons.store');
        Route::post('/professor/courses/{course}/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
        
        Route::get('/professor/submissions/{submission}', [AssignmentController::class, 'showSubmission'])->name('submissions.show');
        Route::post('/professor/submissions/{submission}/grade', [AssignmentController::class, 'gradeSubmission'])->name('submissions.grade');
    });

    // 6. Student Routes
    Route::middleware('role:student')->group(function () {
        Route::get('/student/courses', [CourseController::class, 'studentCourses'])->name('student.courses');
        Route::get('/student/courses/{course}', [CourseController::class, 'showStudentCourse'])->name('student.courses.show');
        Route::get('/student/checkout/{course}', [CourseController::class, 'showCheckout'])->name('student.checkout');
        Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
        
        Route::post('/lessons/{lesson}/complete', [LessonController::class, 'toggleComplete'])->name('lessons.complete');
        Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
    });
});
