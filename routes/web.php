<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::resource('/dashboard',DashboardController::class);

// Students Routes
Route::resource('/students',StudentController::class);

// Courses Routes
Route::resource('/courses',CourseController::class);

// Subjects Routes
Route::resource('/subjects',SubjectController::class);

// Department Routes
Route::resource('/departments',DepartmentController::class);


Route::resource('/teachers', TeacherController::class);


