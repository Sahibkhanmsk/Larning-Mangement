<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth', 'verified')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Student Routes
    Route::get('/all-courses', [\App\Http\Controllers\StudentCourseController::class, 'index'])->name('student.courses.index');
    Route::get('/my-courses', [\App\Http\Controllers\StudentCourseController::class, 'myCourses'])->name('student.courses.my');
    Route::get('/course/{course:slug}', [\App\Http\Controllers\StudentCourseController::class, 'show'])->name('student.courses.show');
    Route::get('/course/{course:slug}/continue', [\App\Http\Controllers\StudentCourseController::class, 'continue'])->name('student.courses.continue');
    Route::get('/course/{course:slug}/lesson/{lesson:slug}', [\App\Http\Controllers\StudentCourseController::class, 'lesson'])->name('student.courses.lesson');
    Route::post('/course/{course}/enroll', [\App\Http\Controllers\StudentCourseController::class, 'enroll'])->name('student.courses.enroll');
    Route::post('/course/{course}/lesson/{lesson}/complete', [\App\Http\Controllers\StudentCourseController::class, 'completeLesson'])->name('student.courses.complete');

    // Cart Routes
    Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('student.cart.index');
    Route::post('/cart/add/{module}', [\App\Http\Controllers\CartController::class, 'add'])->name('student.cart.add');
    Route::delete('/cart/remove/{module}', [\App\Http\Controllers\CartController::class, 'remove'])->name('student.cart.remove');
    Route::post('/cart/clear', [\App\Http\Controllers\CartController::class, 'clear'])->name('student.cart.clear');
    Route::get('/cart/checkout', [\App\Http\Controllers\CartController::class, 'checkout'])->name('student.cart.checkout');
    Route::post('/cart/checkout', [\App\Http\Controllers\CartController::class, 'processCheckout'])->name('student.cart.process');

    // Payment Routes
    Route::get('/checkout/{course:slug}', [\App\Http\Controllers\PaymentController::class, 'checkout'])->name('student.payments.checkout');
    Route::get('/checkout/{course:slug}/module/{module}', [\App\Http\Controllers\PaymentController::class, 'moduleCheckout'])->name('student.payments.module.checkout');
    Route::post('/checkout/{course:slug}', [\App\Http\Controllers\PaymentController::class, 'process'])->name('student.payments.process');

    // Shared Teacher & Admin Course Management
    Route::middleware(['role:admin|teacher'])->group(function () {
        Route::post('courses/{id}/restore', [\App\Http\Controllers\CourseController::class, 'restore'])->name('courses.restore');
        Route::resource('courses', \App\Http\Controllers\CourseController::class);
        Route::get('courses/{course}/modules', [\App\Http\Controllers\CourseController::class, 'modules'])->name('courses.modules');
        Route::post('courses/{course}/modules', [\App\Http\Controllers\CourseController::class, 'storeModule'])->name('courses.modules.store');
        Route::delete('modules/{module}', [\App\Http\Controllers\CourseController::class, 'destroyModule'])->name('modules.destroy');
        
        // Lesson Management
        Route::post('modules/{module}/lessons', [\App\Http\Controllers\LessonController::class, 'store'])->name('lessons.store');
        Route::delete('lessons/{lesson}', [\App\Http\Controllers\LessonController::class, 'destroy'])->name('lessons.destroy');
    });

    // Admin Only System Management
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/payments', [\App\Http\Controllers\PaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments/{payment}/approve', [\App\Http\Controllers\PaymentController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{payment}/reject', [\App\Http\Controllers\PaymentController::class, 'reject'])->name('payments.reject');
        
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
        Route::post('users/{id}/restore', [\App\Http\Controllers\Admin\UserController::class, 'restore'])->name('users.restore');
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['show']);
        Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
    });
});

require __DIR__.'/auth.php';
