<?php

use App\Http\Controllers\CampusController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');
Route::get('/campus-3d', [CampusController::class, 'index'])->name('campus.index');
