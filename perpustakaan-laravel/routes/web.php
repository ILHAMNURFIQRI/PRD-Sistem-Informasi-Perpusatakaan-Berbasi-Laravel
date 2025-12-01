<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;

Route::get('/', function () {
    $totalBuku = Buku::count(); // Jumlah judul buku
    $totalStok = Buku::sum('stok'); // Total semua stok buku
    $totalAnggota = User::count();
    $totalPeminjaman = Peminjaman::count();
    
    // Ambil cover buku dari storage untuk animasi background
    $coverPath = storage_path('app/public/covers');
    $covers = [];
    if (File::exists($coverPath)) {
        $files = File::files($coverPath);
        $covers = collect($files)
            ->map(fn($file) => basename($file->getPathname()))
            ->shuffle()
            ->take(10) // Ambil 10 cover untuk animasi
            ->toArray();
    }
    
    return view('welcome', compact('totalBuku', 'totalStok', 'totalAnggota', 'totalPeminjaman', 'covers'));
});

// Route dengan middleware auth dan verified (PRD 4.1)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard - Accessible by all authenticated users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Notifications API
    Route::get('/api/notifications', [NotificationController::class, 'getNotifications'])->name('notifications.get');
    
    // Katalog Buku - Accessible by all authenticated users (read-only)
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
    Route::get('/katalog/{id}', [KatalogController::class, 'show'])->name('katalog.show');
    Route::post('/katalog/{id}/ask-ai', [KatalogController::class, 'askAI'])->name('katalog.askAI');
    
    // Profile Management (dengan field kustom: nim, program_studi, kontak)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ========================================
    // MAHASISWA ROUTES
    // ========================================
    Route::middleware('role:Mahasiswa')->group(function () {
        // Peminjaman - Mahasiswa hanya bisa index (lihat riwayat) dan store (ajukan peminjaman)
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('mahasiswa.peminjaman.index');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
    });

    // ========================================
    // PETUGAS & ADMIN ROUTES
    // ========================================
    Route::prefix('admin')->middleware('role:Petugas|Admin')->group(function () {
        
        // Kategori Management (CRUD)
        Route::resource('kategoris', KategoriController::class)->names([
            'index' => 'kategoris.index',
            'create' => 'kategoris.create',
            'store' => 'kategoris.store',
            'show' => 'kategoris.show',
            'edit' => 'kategoris.edit',
            'update' => 'kategoris.update',
            'destroy' => 'kategoris.destroy',
        ]);
        
        // Buku Management (CRUD dengan upload cover)
        Route::resource('bukus', BukuController::class)->names([
            'index' => 'bukus.index',
            'create' => 'bukus.create',
            'store' => 'bukus.store',
            'show' => 'bukus.show',
            'edit' => 'bukus.edit',
            'update' => 'bukus.update',
            'destroy' => 'bukus.destroy',
        ]);
        // Alias untuk admin.buku.index
        Route::get('/buku', [BukuController::class, 'index'])->name('admin.buku.index');
        
        // Transaksi Management (Approve, Reject, Return)
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('admin.transaksi.index');
        Route::get('/transaksi/{peminjaman}', [TransaksiController::class, 'show'])->name('admin.transaksi.show');
        Route::post('/transaksi/{peminjaman}/approve', [TransaksiController::class, 'approve'])->name('admin.transaksi.approve');
        Route::post('/transaksi/{peminjaman}/reject', [TransaksiController::class, 'reject'])->name('admin.transaksi.reject');
        Route::post('/transaksi/{peminjaman}/return', [TransaksiController::class, 'markAsReturned'])->name('admin.transaksi.return');
        // Alias untuk admin.peminjaman.index
        Route::get('/peminjaman', [TransaksiController::class, 'index'])->name('admin.peminjaman.index');
        
        // Anggota - Petugas bisa READ only (PRD 2.2)
        Route::get('/anggota', [AnggotaController::class, 'index'])->name('admin.anggota.index');
    // Allow Petugas to view member details (show)
    Route::get('/anggota/{anggotum}', [AnggotaController::class, 'show'])
        ->whereNumber('anggotum')
        ->name('admin.anggota.show')
        ->middleware('role:Petugas|Admin');
        
        // Laporan - Admin & Petugas bisa akses (Export PDF)
        Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');
        Route::post('/laporan/export-pdf', [LaporanController::class, 'exportPDF'])->name('admin.laporan.exportPDF');
        Route::post('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('admin.laporan.exportExcel');
        Route::post('/laporan/export-excel-xlsx', [LaporanController::class, 'exportExcelXlsx'])->name('admin.laporan.exportExcelXlsx');
    });

    // ========================================
    // ADMIN ONLY ROUTES
    // ========================================
    Route::prefix('admin')->middleware('role:Admin')->group(function () {
        
    // Anggota Management - Admin full CRUD (kecuali index and show which are available to Petugas)
    Route::get('/anggota/create', [AnggotaController::class, 'create'])->name('admin.anggota.create');
    Route::post('/anggota', [AnggotaController::class, 'store'])->name('admin.anggota.store');
    Route::get('/anggota/{anggotum}/edit', [AnggotaController::class, 'edit'])->name('admin.anggota.edit');
    Route::put('/anggota/{anggotum}', [AnggotaController::class, 'update'])->name('admin.anggota.update');
    Route::delete('/anggota/{anggotum}', [AnggotaController::class, 'destroy'])->name('admin.anggota.destroy');
        
        // Role & Permission Management (PRD 4.8)
        Route::resource('roles', RoleController::class)->names([
            'index' => 'admin.roles.index',
            'create' => 'admin.roles.create',
            'store' => 'admin.roles.store',
            'show' => 'admin.roles.show',
            'edit' => 'admin.roles.edit',
            'update' => 'admin.roles.update',
            'destroy' => 'admin.roles.destroy',
        ]);

        // Permissions management (Admin only)
        Route::get('/permissions', [\App\Http\Controllers\Admin\PermissionController::class, 'index'])->name('admin.permissions.index');
        Route::get('/permissions/create', [\App\Http\Controllers\Admin\PermissionController::class, 'create'])->name('admin.permissions.create');
        Route::post('/permissions', [\App\Http\Controllers\Admin\PermissionController::class, 'store'])->name('admin.permissions.store');
        Route::get('/permissions/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'show'])->name('admin.permissions.show');
        Route::get('/permissions/{permission}/edit', [\App\Http\Controllers\Admin\PermissionController::class, 'edit'])->name('admin.permissions.edit');
        Route::put('/permissions/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'update'])->name('admin.permissions.update');
        Route::delete('/permissions/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'destroy'])->name('admin.permissions.destroy');
    });
});

require __DIR__.'/auth.php';
