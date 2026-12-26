<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\LeaderGreetingController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TeachingMaterialController as AdminTeachingMaterialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VisionMissionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TeachingMaterialController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/repositori-perangkat-ajar', [TeachingMaterialController::class, 'index'])->name('teaching-materials.index');
Route::get('/repositori-perangkat-ajar/download/{id}', [TeachingMaterialController::class, 'download'])->name('teaching-materials.download');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('permission:pengguna.kelola')->group(function () {
        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::get('/pengguna/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    Route::prefix('perangkat-ajar')->name('teaching-materials.')->group(function () {
        Route::get('/', [AdminTeachingMaterialController::class, 'index'])
            ->middleware('permission:perangkatajar.lihat')
            ->name('index');
        Route::get('/create', [AdminTeachingMaterialController::class, 'create'])
            ->middleware('permission:perangkatajar.tambah')
            ->name('create');
        Route::post('/', [AdminTeachingMaterialController::class, 'store'])
            ->middleware('permission:perangkatajar.tambah')
            ->name('store');
        Route::get('/{teachingMaterial}/edit', [AdminTeachingMaterialController::class, 'edit'])
            ->middleware('permission:perangkatajar.kelola')
            ->name('edit');
        Route::put('/{teachingMaterial}', [AdminTeachingMaterialController::class, 'update'])
            ->middleware('permission:perangkatajar.kelola')
            ->name('update');
        Route::delete('/{teachingMaterial}', [AdminTeachingMaterialController::class, 'destroy'])
            ->middleware('permission:perangkatajar.kelola')
            ->name('destroy');
    });

    Route::prefix('berita')->name('news.')->group(function () {
        Route::get('/', [AdminNewsController::class, 'index'])
            ->middleware('permission:berita.lihat')
            ->name('index');
        Route::get('/create', [AdminNewsController::class, 'create'])
            ->middleware('permission:berita.kelola')
            ->name('create');
        Route::post('/', [AdminNewsController::class, 'store'])
            ->middleware('permission:berita.kelola')
            ->name('store');
        Route::get('/{news}/edit', [AdminNewsController::class, 'edit'])
            ->middleware('permission:berita.kelola')
            ->name('edit');
        Route::put('/{news}', [AdminNewsController::class, 'update'])
            ->middleware('permission:berita.kelola')
            ->name('update');
        Route::delete('/{news}', [AdminNewsController::class, 'destroy'])
            ->middleware('permission:berita.kelola')
            ->name('destroy');
    });

    Route::prefix('pengumuman')->name('announcements.')->middleware('permission:pengumuman.kelola')->group(function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('index');
        Route::get('/create', [AnnouncementController::class, 'create'])->name('create');
        Route::post('/', [AnnouncementController::class, 'store'])->name('store');
        Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('edit');
        Route::put('/{announcement}', [AnnouncementController::class, 'update'])->name('update');
        Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('permission:konten.kelola')->group(function () {
        Route::prefix('hero-slider')->name('hero-sliders.')->group(function () {
            Route::get('/', [HeroSliderController::class, 'index'])->name('index');
            Route::get('/create', [HeroSliderController::class, 'create'])->name('create');
            Route::post('/', [HeroSliderController::class, 'store'])->name('store');
            Route::get('/{heroSlider}/edit', [HeroSliderController::class, 'edit'])->name('edit');
            Route::put('/{heroSlider}', [HeroSliderController::class, 'update'])->name('update');
            Route::delete('/{heroSlider}', [HeroSliderController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('sambutan-pimpinan')->name('leader-greetings.')->group(function () {
            Route::get('/', [LeaderGreetingController::class, 'index'])->name('index');
            Route::get('/create', [LeaderGreetingController::class, 'create'])->name('create');
            Route::post('/', [LeaderGreetingController::class, 'store'])->name('store');
            Route::get('/{leaderGreeting}/edit', [LeaderGreetingController::class, 'edit'])->name('edit');
            Route::put('/{leaderGreeting}', [LeaderGreetingController::class, 'update'])->name('update');
            Route::delete('/{leaderGreeting}', [LeaderGreetingController::class, 'destroy'])->name('destroy');
        });

        Route::get('/visi-misi', [VisionMissionController::class, 'edit'])->name('vision-missions.edit');
        Route::put('/visi-misi', [VisionMissionController::class, 'update'])->name('vision-missions.update');

        Route::prefix('program-studi')->name('study-programs.')->group(function () {
            Route::get('/', [StudyProgramController::class, 'index'])->name('index');
            Route::get('/create', [StudyProgramController::class, 'create'])->name('create');
            Route::post('/', [StudyProgramController::class, 'store'])->name('store');
            Route::get('/{studyProgram}/edit', [StudyProgramController::class, 'edit'])->name('edit');
            Route::put('/{studyProgram}', [StudyProgramController::class, 'update'])->name('update');
            Route::delete('/{studyProgram}', [StudyProgramController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('fasilitas')->name('facilities.')->group(function () {
            Route::get('/', [FacilityController::class, 'index'])->name('index');
            Route::get('/create', [FacilityController::class, 'create'])->name('create');
            Route::post('/', [FacilityController::class, 'store'])->name('store');
            Route::get('/{facility}/edit', [FacilityController::class, 'edit'])->name('edit');
            Route::put('/{facility}', [FacilityController::class, 'update'])->name('update');
            Route::delete('/{facility}', [FacilityController::class, 'destroy'])->name('destroy');
        });

        Route::get('/pengaturan', [SiteSettingController::class, 'edit'])->name('site-settings.edit');
        Route::put('/pengaturan', [SiteSettingController::class, 'update'])->name('site-settings.update');
    });
});
