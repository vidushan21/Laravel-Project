<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

route::view('/siba','siba');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/studentDetails', [App\Http\Controllers\studentController::class, 'student']);

Route::get('/newaddstudents', [App\Http\Controllers\studentController::class, 'addstudents']);

Route::post('/newaddstudentsDetails', [App\Http\Controllers\studentController::class, 'StoreStudentDetails']);

Route::get('/managestudents', [App\Http\Controllers\studentController::class, 'managestudents']);



Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/edit_students/{id}', [StudentController::class, 'edit'])->name('students.edit');
Route::post('/update_students/{id}', [StudentController::class, 'update'])->name('students.update');
Route::get('/delete_students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
