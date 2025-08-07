<?php

use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudentsController::class, 'students'])->name('students');

Route::get('/students', [StudentsController::class, 'students'])->name('students');
Route::get('/students/{studentId}', [StudentsController::class, 'show'])->name('students.show');