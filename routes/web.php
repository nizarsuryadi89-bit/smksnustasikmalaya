<?php

use App\Http\Controllers\Admin\AdmissionController as AdminAdmissionController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\HeroController as AdminHeroController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\CampusController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');
Route::get('/campus-3d', [CampusController::class, 'index'])->name('campus.index');

// Public news portal
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{article:slug}', [NewsController::class, 'show'])->name('news.show');

// Public SPMB / New Student Registration
Route::prefix('spmb')->name('spmb.')->group(function (): void {
    Route::get('/', [AdmissionController::class, 'index'])->name('index');
    Route::post('/', [AdmissionController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('store');
    Route::get('/berhasil', [AdmissionController::class, 'success'])->name('success');
    Route::get('/cek', [AdmissionController::class, 'checkForm'])->name('check');
    Route::post('/cek', [AdmissionController::class, 'checkStatus'])
        ->middleware('throttle:10,1')
        ->name('status');
});

// Admin authentication
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    // Protected admin news portal
    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::redirect('/', '/admin/berita')->name('dashboard');
        Route::get('/berita', [AdminArticleController::class, 'index'])->name('articles.index');
        Route::get('/berita/buat', [AdminArticleController::class, 'create'])->name('articles.create');
        Route::post('/berita', [AdminArticleController::class, 'store'])->name('articles.store');
        Route::get('/berita/{article}/edit', [AdminArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/berita/{article}', [AdminArticleController::class, 'update'])->name('articles.update');
        Route::patch('/berita/{article}/publikasi', [AdminArticleController::class, 'togglePublish'])->name('articles.toggle-publish');
        Route::delete('/berita/{article}', [AdminArticleController::class, 'destroy'])->name('articles.destroy');

        Route::get('/hero', [AdminHeroController::class, 'edit'])->name('hero.edit');
        Route::put('/hero', [AdminHeroController::class, 'update'])->name('hero.update');
        Route::delete('/hero', [AdminHeroController::class, 'reset'])->name('hero.reset');

        Route::get('/spmb', [AdminAdmissionController::class, 'index'])->name('admissions.index');
        Route::get('/spmb/export', [AdminAdmissionController::class, 'export'])->name('admissions.export');
        Route::get('/spmb/{admission}', [AdminAdmissionController::class, 'show'])->name('admissions.show');
        Route::patch('/spmb/{admission}', [AdminAdmissionController::class, 'updateStatus'])->name('admissions.update-status');
        Route::delete('/spmb/{admission}', [AdminAdmissionController::class, 'destroy'])->name('admissions.destroy');
    });
});
