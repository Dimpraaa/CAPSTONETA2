<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

// Redirect halaman utama ke Meja 1 secara default
Route::get('/', function () {
    return redirect()->route('menu.index', ['table_number' => 1]);
});

// ==========================================
// RUTE AUTHENTIKASI (Login, Register, Logout)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// RUTE PELANGGAN (Customer Side)
// ==========================================
Route::get('/menu/{table_number}', [MenuController::class, 'index'])->name('menu.index');
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
Route::get('/order-success/{id}', [OrderController::class, 'success'])->name('order.success');
Route::get('/history/{table_number}', [OrderController::class, 'history'])->name('order.history');

// Webhook Midtrans (Jika menggunakan integrasi asli, tambahkan pengecualian CSRF)
Route::post('/midtrans/webhook', [OrderController::class, 'webhook'])
    ->withoutMiddleware([ValidateCsrfToken::class])
    ->name('midtrans.webhook');

// ==========================================
// RUTE TERLINDUNGI (Wajib Login: Admin & Staff)
// ==========================================
Route::middleware('auth')->group(function () {

    // Dashboard Utama Admin (Statistik Pendapatan & Pesanan Terbaru)
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::patch('/admin/menu/{id}/toggle', [App\Http\Controllers\AdminController::class, 'menuToggleStock'])->name('admin.menu.toggle');

    Route::get('/admin/users', [\App\Http\Controllers\AdminController::class, 'userIndex'])->name('admin.users.index');
    Route::post('/admin/users', [\App\Http\Controllers\AdminController::class, 'userStore'])->name('admin.users.store');
    Route::put('/admin/users/{id}', [\App\Http\Controllers\AdminController::class, 'userUpdate'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [\App\Http\Controllers\AdminController::class, 'userDestroy'])->name('admin.users.destroy');

    // Manajemen Menu (CRUD)
    Route::get('/admin/menu', [AdminController::class, 'menuIndex'])->name('admin.menu.index');
    Route::post('/admin/menu', [AdminController::class, 'menuStore'])->name('admin.menu.store');
    Route::put('/admin/menu/{id}', [AdminController::class, 'menuUpdate'])->name('admin.menu.update');
    Route::delete('/admin/menu/{id}', [AdminController::class, 'menuDestroy'])->name('admin.menu.destroy');
    Route::get('/history/{table_number}', [OrderController::class, 'history'])
        ->name('order.history')
        ->middleware('auth');

    // Manajemen Meja & QR Code
    Route::get('/admin/tables', [AdminController::class, 'tableIndex'])->name('admin.tables.index');
    Route::post('/admin/tables', [AdminController::class, 'tableStore'])->name('admin.tables.store');
    Route::delete('/admin/tables/{id}', [AdminController::class, 'tableDestroy'])->name('admin.tables.destroy');

    // Kitchen Monitor (Monitor Antrean Dapur)
    Route::get('/kitchen', [DashboardController::class, 'kitchen'])->name('kitchen.index');
    Route::post('/order/{id}/status', [DashboardController::class, 'updateStatus'])->name('order.status');
    Route::post('/admin/order/{id}/confirm-payment', [\App\Http\Controllers\AdminController::class, 'confirmPayment'])
        ->name('admin.order.confirmPayment');
});
