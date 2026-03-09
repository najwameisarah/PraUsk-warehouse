<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionInController;
use App\Http\Controllers\TransactionOutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {

    Route::middleware('role:superadmin,admin')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::resource('suppliers', SupplierController::class);
        // Note: Supplier dan User Management juga ditaruh di sini nanti
    });

    // --- KHUSUS PETUGAS (Input Transaksi) ---
    Route::middleware('role:superadmin,petugas')->group(function () {
        Route::get('/transaksi-masuk', [TransactionInController::class, 'index'])->name('transactions.in.index');
        Route::post('/transaksi-masuk', [TransactionInController::class, 'store'])->name('transactions.in.store');

        // Route::get('/transaksi-keluar', function() { return redirect('/dashboard'); })->name('transaction.out.index');
        Route::get('/transaksi-keluar', [TransactionOutController::class, 'index'])->name('transactions.out.index');
        Route::post('/transaksi-keluar', [TransactionOutController::class, 'store'])->name('transactions.out.store');
    });

    // --- KHUSUS MANAGER (Laporan) ---
    Route::middleware('role:superadmin,manager')->group(function () {
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/cetak', [ReportController::class, 'downloadPdf'])->name('reports.pdf');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
