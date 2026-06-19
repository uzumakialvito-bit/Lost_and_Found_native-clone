<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Lost & Fine
|--------------------------------------------------------------------------
*/

// Home / Landing
Route::get('/', [HomeController::class, 'index'])->name('home');

// ─── Auth Routes ──────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login',   [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register',[RegisteredUserController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ─── Authenticated User Routes ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile',          [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',        [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password',[ProfileController::class, 'updatePassword'])->name('profile.password');

    // Items (Barang)
    Route::get('/laporan/buat',     [ItemController::class, 'create'])->name('items.create');
    Route::post('/laporan',         [ItemController::class, 'store'])->name('items.store');
    Route::get('/laporan/saya',     [ItemController::class, 'myItems'])->name('items.my');
    Route::get('/laporan/{item}',   [ItemController::class, 'show'])->name('items.show');
    Route::get('/laporan/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::patch('/laporan/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/laporan/{item}',[ItemController::class, 'destroy'])->name('items.destroy');
    Route::post('/laporan/{item}/report', [\App\Http\Controllers\ReportController::class, 'store'])->name('items.report');

    // Notifications
    Route::post('/notifikasi/{notification}/baca', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifikasi/baca-semua',           [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                  [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/postingan',         [AdminController::class, 'items'])->name('items');
    Route::delete('/postingan/{item}',[AdminController::class, 'destroyItem'])->name('items.destroy');
    Route::get('/pengguna',          [AdminController::class, 'users'])->name('users');
    Route::patch('/pengguna/{user}/suspend', [AdminController::class, 'toggleSuspend'])->name('users.suspend');
    Route::get('/laporan',           [AdminController::class, 'reports'])->name('reports');
    Route::delete('/laporan/{report}/abaikan', [AdminController::class, 'dismissReport'])->name('reports.dismiss');
});
