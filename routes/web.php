<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeachingMaterialController;
use App\Http\Controllers\NewsController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/repositori-perangkat-ajar', [TeachingMaterialController::class, 'index'])->name('teaching-materials.index');
Route::get('/repositori-perangkat-ajar/download/{id}', [TeachingMaterialController::class, 'download'])->name('teaching-materials.download');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
