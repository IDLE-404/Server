<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ByCurriculumController;
use App\Http\Controllers\ControlWorksController;
use App\Http\Controllers\CourseSemesterPlanController;
use App\Http\Controllers\CurrentAcademicYearController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\DispatcherController;
use App\Http\Controllers\HeadTeacherController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, "index"])->name("index");

Route::get('/login', [AuthController::class, "login_form"])->name("login_form");
Route::post('/login', [AuthController::class, "login"])->name("login");
Route::post('/logout', [AuthController::class, "logout"])->name('logout');

Route::get('/admin', [AdminController::class, "dashboard"])->name("admin.dashboard");
Route::get('/register_student', [AdminController::class, "register_student"])->name("admin.register_student");


Route::get('/dispatcher', [DispatcherController::class, "main"])->name("dispatcher");

// Кабинет завуча
Route::get('/head_teacher', [HeadTeacherController::class, "main"])->name("head_teacher");
Route::get('/curriculum', [CurriculumController::class, "create"])->name("curriculum_form");
Route::post('/curriculum', [CurriculumController::class, "store"])->name("curriculum.store");

Route::get('/by_semester', [CourseSemesterPlanController::class, "create"])->name("by_semester");
Route::get('/control_works', [ControlWorksController::class, "create"])->name("control_works");
Route::get('/by_rup', [ByCurriculumController::class, "create"])->name("by_rup");
Route::get('/current_year', [CurrentAcademicYearController::class, "create"])->name("current_year");
Route::get('/semester', [SemesterController::class, "create"])->name("semester");

// Добавление специальности
Route::get('/specialties/create', [SpecialtyController::class, 'create'])->name('specialties.create');
Route::post('/specialties', [SpecialtyController::class, 'store'])->name('specialties.store');
Route::get('/specialties', [SpecialtyController::class, 'index'])->name('specialties.index');

Route::get('/head_teacher/schedule', [ScheduleController::class, 'index'])->name('head_teacher.schedule.index');
Route::get('/head_teacher/schedule/create', [ScheduleController::class, 'create'])->name('head_teacher.schedule.create');
Route::post('/head_teacher/schedule', [ScheduleController::class, 'store'])->name('head_teacher.schedule.store');