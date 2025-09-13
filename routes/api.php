<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/display-student-deytails', [App\Http\Controllers\studentsAPI::class, 'index']);

Route::get('/display-student-data/{id}', [App\Http\Controllers\studentsAPI::class, 'show']);