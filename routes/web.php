<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminController;

Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'authenticate']);

Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'store']);

Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/form-masyarakat', function () {
    return view('form-masyarakat');
    
});

Route::post('/form-masyarakat', [PengaduanController::class, 'store']);

Route::get('/dashboard-masyarakat', [PengaduanController::class, 'dashboard']);

Route::get('/admin-dashboard', [PengaduanController::class, 'admin']);

Route::get('/admin', [AdminController::class, 'index']);

Route::get('/selesai/{id}', [AdminController::class, 'selesai']);

Route::get('/hapus/{id}', [AdminController::class, 'hapus']);

Route::get('/', function () {
    return view('welcome');
});
