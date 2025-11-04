<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('student-assessment.index');
});


Auth::routes();


Route::get('/home', function () {
    return view('student-assessment.index');
})->name('home');


Route::get('/register-student', [StudentController::class, 'create']);
Route::post('/register-student', [StudentController::class, 'store']);
Route::get('/students', [StudentController::class, 'index']);


Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');