<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\studentcontroller;

Route::get('/', function () {
    return view('welcome');
});

// Main routes
Route::get('/listmaster', [studentcontroller::class, 'studmasterlist'])->name('student.list');
Route::post('/student/add', [studentcontroller::class, 'addstudent'])->name('student.add');

// Edit / Update / Delete
Route::get('/student/edit/{index}', [studentcontroller::class, 'editstudent'])->name('student.edit');
Route::put('/student/update/{index}', [studentcontroller::class, 'updatestudent'])->name('student.update');
Route::delete('/student/delete/{index}', [studentcontroller::class, 'deletestudent'])->name('student.delete');
