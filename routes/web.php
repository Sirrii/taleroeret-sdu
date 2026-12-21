<?php

use App\Http\Controllers\FacultyController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::view('/holdet', 'holdet')->name('holdet');

Route::get('/fakulteter/{faculty}', [FacultyController::class, 'show'])->name('faculties.show');
