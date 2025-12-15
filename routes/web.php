<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaAcaraController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressBeritaAcaraController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::get('/login', [AuthController::class, "login"])->name('login');
Route::post('/login', [AuthController::class, "loginPost"])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->prefix('/admin')->group(function () {
    Route::get('dashboard', [DashboardController::class, "index"])->name('admin.dashboard');
    Route::resource("/users", UserController::class);
});


Route::middleware(["auth"])->group(function () {
    Route::resource('berita-acara', BeritaAcaraController::class)
        ->names('admin.berita-acara');
    Route::post(
        'berita-acara/{beritaAcara}/submit',
        [BeritaAcaraController::class, 'submit']
    )->name('admin.berita-acara.submit');



    Route::get(
        '/progress-berita-acara',
        [ProgressBeritaAcaraController::class, 'index']
    )->name('admin.progress-berita-acara.index');

    Route::get(
        'progress-berita-acara/{beritaAcara}',
        [ProgressBeritaAcaraController::class, 'show']
    )->name('admin.progress-berita-acara.show');

    Route::get(
        'progress-berita-acara/{beritaAcara}/review',
        [ProgressBeritaAcaraController::class, 'review']
    )->name('admin.progress-berita-acara.review');

    Route::get(
        'progress-berita-acara/{beritaAcara}/sign',
        [ProgressBeritaAcaraController::class, 'sign']
    )->name('admin.progress-berita-acara.sign');

    Route::post(
        'progress-berita-acara/{beritaAcara}',
        [ProgressBeritaAcaraController::class, 'store']
    )->name('admin.progress-berita-acara.store');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');


    Route::get(
        'berita-acara/{beritaAcara}/download',
        [BeritaAcaraController::class, 'download']
    )->name('admin.berita-acara.download');

    Route::get(
        'notifications',
        [NotificationController::class, 'index']
    )->name('admin.notifications');


    Route::get('notifications/{notification}/read', [NotificationController::class, 'read'])
        ->name('admin.notifications.read');

    Route::delete('notifications/{notification}', [NotificationController::class, 'destroy'])
        ->name('admin.notifications.destroy');

});
