<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
Route::get('/', function () {
    return view('welcome');
});

Route::post('/logout', [AuthController::class, 'Logout' ])->name('logout');
//Auth
Route::middleware('guest')->controller(AuthController::class)->group(function(){
Route::get('/register', 'showRegister')->name('show.register');
Route::get('/login', 'showLogin' )->name('show.login');

Route::post('/register', 'Register')->name('register');
Route::post('/login', 'Login' )->name('login');
});



Route::middleware('auth')->controller(StudentController::class)->group(function (){
Route::get('/student', 'index')->name('student.index');
Route::get('/student/create', 'create')->name('student.create')->middleware('auth');
Route::get('/student/{students}', 'display')->name('student.display');
Route::post('/student/', 'store')->name('student.store');
Route::delete('/student/{students}', 'destroy')->name('student.destroy');
});