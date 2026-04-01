<?php

use App\Http\Controllers\StudentContorller;
use Illuminate\Support\Facades\Route;

Route::get('/',[StudentContorller::class,'index'])->name('dashboard');
Route::get('/create',[StudentContorller::class,'create'])->name('create');
Route::post('/create',[StudentContorller::class,'createStudent'])->name('create-student');
Route::get('/edit/{id}',[StudentContorller::class,'edit'])->name('edit');
Route::post('/edit/{id}',[StudentContorller::class,'updateStudent'])->name('update');
Route::get('/delete/{id}',[StudentContorller::class,'deleteStudent'])->name('delete');
Route::get('/problem-solve',[StudentContorller::class,'problemSovle'])->name('problem-solve');