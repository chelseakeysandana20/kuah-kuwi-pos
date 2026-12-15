<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\StokController;

// Route Publik (Bisa diakses tanpa login)
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'owner') {
            return redirect()->route('owner.dashboard');
        }
        if ($role === 'staff_dapur') {
            return redirect()->route('dapur.stok');
        }
        return redirect()->route('kasir.index');
    }

    return view('landing');
});

// Route Guest (Hanya bisa diakses jika BELUM login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Route Auth (Hanya bisa diakses jika SUDAH login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Report Matriks Stock Opname (Bisa diakses Owner & Staff Dapur)
    Route::get('/stok/report', [StokController::class, 'report'])->name('stok.report');

    // Grup Khusus Owner
    Route::middleware('role:owner')->prefix('owner')->group(function () {
        Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('owner.dashboard');
        Route::get('/dashboard/export', [OwnerController::class, 'exportLaporan'])->name('owner.export');

        // Manajemen Menu & Kategori
        Route::get('/menu', [OwnerController::class, 'menu'])->name('owner.menu');
        Route::post('/menu', [OwnerController::class, 'storeMenu'])->name('owner.menu.store');
        Route::put('/menu/{id}', [OwnerController::class, 'updateMenu'])->name('owner.menu.update');
        Route::patch('/menu/{id}/toggle', [OwnerController::class, 'toggleMenuAvailability'])->name('owner.menu.toggle');
        Route::delete('/menu/{id}', [OwnerController::class, 'destroyMenu'])->name('owner.menu.destroy');
        Route::post('/category', [OwnerController::class, 'storeCategory'])->name('owner.category.store');

        // Riwayat Transaksi (Terpisah)
        Route::get('/riwayat', [OwnerController::class, 'riwayat'])->name('owner.riwayat');

        // Pantauan Stok Dapur (Terpisah)
        Route::get('/stok', [OwnerController::class, 'stok'])->name('owner.stok');
        Route::get('/stok/export', [OwnerController::class, 'exportStok'])->name('owner.stok.export');
        Route::post('/ingredients', [StokController::class, 'storeIngredient'])->name('owner.ingredients.store');

        // Redirect cadangan dari URL lama /owner/monitoring
        Route::get('/monitoring', fn () => redirect()->route('owner.riwayat'))->name('owner.monitoring');

        // Manajemen Akun Staff
        Route::get('/staff', [OwnerController::class, 'staff'])->name('owner.staff');
        Route::post('/staff', [OwnerController::class, 'storeStaff'])->name('owner.staff.store');
        Route::put('/staff/{id}', [OwnerController::class, 'updateStaff'])->name('owner.staff.update');
        Route::delete('/staff/{id}', [OwnerController::class, 'destroyStaff'])->name('owner.staff.destroy');
    });

    // Grup Khusus Kasir
    Route::middleware('role:kasir')->prefix('kasir')->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('kasir.index');
        Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('kasir.checkout');
        Route::get('/struk/{id}', [PosController::class, 'cetakStruk'])->name('kasir.struk');
        Route::get('/openticket', [PosController::class, 'openTicket'])->name('kasir.openticket');
        Route::post('/openticket/complete/{id}', [PosController::class, 'completeTicket'])->name('kasir.openticket.complete');
        Route::get('/riwayat', [PosController::class, 'riwayat'])->name('kasir.riwayat');
        Route::get('/tutup-kasir/download', [PosController::class, 'downloadLaporanTutupKasir'])->name('kasir.tutup.download');
        Route::post('/tutup-kasir/konfirmasi', [PosController::class, 'konfirmasiTutupKasir'])->name('kasir.tutup.konfirmasi');
        Route::get('/rekap-hari-ini', [PosController::class, 'getRekapHariIni'])->name('kasir.rekap');
    });

    // Grup Khusus Staff Dapur
    Route::middleware('role:staff_dapur')->prefix('dapur')->group(function () {
        Route::get('/stok', [StokController::class, 'index'])->name('dapur.stok');
        Route::post('/stok/update', [StokController::class, 'bulkUpdate'])->name('stok.bulk-update');
        Route::put('/stok/ingredient/{id}', [StokController::class, 'updateIngredient'])->name('dapur.ingredient.update');
        Route::delete('/stok/ingredient/{id}', [StokController::class, 'destroyIngredient'])->name('dapur.ingredient.destroy');
        Route::get('/riwayat', [StokController::class, 'riwayat'])->name('dapur.riwayat');
    });
});