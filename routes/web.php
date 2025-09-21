<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PengajuanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// AUTH USER (LOGIN & REGISTER)
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// PENGAJUAN USER (Hanya jika login user)
Route::middleware('auth')->group(function () {
    Route::resource('pengajuan', PengajuanController::class);
});

// ADMIN
Route::prefix('admin')->group(function () {
    // login admin
    Route::get('login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AdminController::class, 'login'])->name('admin.login.post');
    Route::get('logout', [AdminController::class, 'logout'])->name('admin.logout');

    // halaman admin hanya untuk admin yang login
    Route::middleware('auth:admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::get('pengajuan/{id}/edit', [AdminController::class, 'edit'])->name('admin.pengajuan.edit');
        Route::put('pengajuan/{id}', [AdminController::class, 'update'])->name('admin.pengajuan.update');
    });
});
