<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
\nRoute::get('/fakulteter/{faculty}', [FacultyController::class, 'show'])->name('faculties.show');\n