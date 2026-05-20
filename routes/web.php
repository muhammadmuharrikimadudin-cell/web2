<?php

use Illuminate\Support\Facades\Route;

// Home route
Route::get('/', function () {
    return view('welcome');
});

// Skills route
Route::get('/skills', [App\Http\Controllers\SkillController::class, 'index'])->name('skills.index');
