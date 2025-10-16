<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\TrainingScheduleController;
use App\Http\Controllers\StudentTrainingController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::get('/student/login', function () {
    return view('student.login');
})->name('student.login');

Route::get('/student/register', function () {
    return view('student.register');
})->name('student.register');


Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');


Route::post('/admin/login/submit', [AdminController::class, 'login'])->name('admin.login.submit');



Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/change-password', [AdminController::class, 'showChangePasswordForm'])->name('admin.change.password');
    Route::post('/admin/change-password', [AdminController::class, 'updatePassword'])->name('admin.update.password');

    Route::get('/students', [StudentsController::class, 'index'])->name('students.index');
    Route::get('/students/data', [StudentsController::class, 'getData'])->name('students.data');
    Route::post('/students/create', [StudentsController::class, 'createStudent'])->name('students.create');
    Route::delete('/students/delete/{id}', [StudentsController::class, 'deleteStudent'])->name('students.delete');
    Route::get('/students/edit/{id}', [StudentsController::class, 'edit']);
    Route::put('/students/update/{id}', [StudentsController::class, 'update']);

    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/data', [CourseController::class, 'getData'])->name('courses.data');
    Route::post('/courses/create', [CourseController::class, 'createCourse'])->name('courses.create');
    Route::delete('/courses/delete/{id}', [CourseController::class, 'deleteCourse'])->name('courses.delete');
    Route::get('/courses/edit/{id}', [CourseController::class, 'editCourse'])->name('courses.edit');
    Route::put('/courses/update/{id}', [CourseController::class, 'updateCourse'])->name('courses.update');

    Route::get('/trainers', [TrainerController::class, 'index'])->name('trainers.index');
    Route::get('/trainers/data', [TrainerController::class, 'getData'])->name('trainers.data');
    Route::post('/trainers/create', [TrainerController::class, 'createTrainer'])->name('trainers.create');
    Route::get('/trainers/edit/{id}', [TrainerController::class, 'editTrainer']);
    Route::put('/trainers/update/{id}', [TrainerController::class, 'updateTrainer']);
    Route::delete('/trainers/delete/{id}', [TrainerController::class, 'deleteTrainer']);

    Route::get('/training-schedule', [TrainingScheduleController::class, 'index'])->name('training-schedule.index');
    Route::get('/trainingschedules/data', [TrainingScheduleController::class, 'getData'])->name('trainingschedules.data');
    Route::post('/trainingschedules/create', [TrainingScheduleController::class, 'createtrainingSchedule'])->name('trainingschedules.create');
    Route::get('/trainingschedules/edit/{id}', [TrainingScheduleController::class, 'edit']);
    Route::put('/trainingschedules/update/{id}', [TrainingScheduleController::class, 'update']);
    Route::delete('/trainingschedules/delete/{id}', [TrainingScheduleController::class, 'delete'])->name('trainingschedules.delete');

    Route::get('/student-opt', [StudentTrainingController::class, 'index'])->name('student.opt');

});


require __DIR__.'/auth.php';
