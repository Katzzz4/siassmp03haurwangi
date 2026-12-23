<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemCheckController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProcurementRequestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentGradeController;
use App\Http\Controllers\StudentImportController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

$kelola = RoleMiddleware::class . ':operator,staf';
$operator = RoleMiddleware::class . ':operator';
$lihatSiswa = RoleMiddleware::class . ':operator,staf,kepsek';
$lihatArsip = RoleMiddleware::class . ':operator,staf,kepsek'; // PKS tidak berperan dalam proses arsip

// Halaman awal: pengunjung (belum login) melihat landing page, pengguna yang sudah login langsung ke dashboard.
Route::get('/', function () {
    return auth()->check() ? app(DashboardController::class)->index() : view('landing');
})->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () use ($kelola, $operator, $lihatSiswa, $lihatArsip) {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ---------------- Arsip
    Route::get('/arsip', [ArchiveController::class, 'index'])->middleware($lihatArsip)->name('archives.index');

    Route::middleware($kelola)->group(function () {
        Route::get('/arsip/tambah', [ArchiveController::class, 'create'])->name('archives.create');
        Route::post('/arsip', [ArchiveController::class, 'store'])->name('archives.store');
        Route::get('/arsip/{archive}/ubah', [ArchiveController::class, 'edit'])->whereNumber('archive')->name('archives.edit');
        Route::put('/arsip/{archive}', [ArchiveController::class, 'update'])->whereNumber('archive')->name('archives.update');
    });

    Route::get('/arsip/{archive}', [ArchiveController::class, 'show'])->whereNumber('archive')->middleware($lihatArsip)->name('archives.show');
    Route::get('/arsip/{archive}/unduh', [ArchiveController::class, 'download'])->whereNumber('archive')->middleware($lihatArsip)->name('archives.download');
    Route::post('/arsip/{archive}/disposisi', [ArchiveController::class, 'disposisi'])
        ->whereNumber('archive')->middleware(RoleMiddleware::class . ':kepsek')->name('archives.disposisi');
    Route::delete('/arsip/{archive}', [ArchiveController::class, 'destroy'])
        ->whereNumber('archive')->middleware($operator)->name('archives.destroy');

    // ---------------- Inventaris
    Route::get('/inventaris', [ItemController::class, 'index'])->name('items.index');

    Route::middleware($kelola)->group(function () {
        Route::get('/inventaris/tambah', [ItemController::class, 'create'])->name('items.create');
        Route::post('/inventaris', [ItemController::class, 'store'])->name('items.store');
        Route::get('/inventaris/{item}/ubah', [ItemController::class, 'edit'])->whereNumber('item')->name('items.edit');
        Route::put('/inventaris/{item}', [ItemController::class, 'update'])->whereNumber('item')->name('items.update');
        Route::post('/inventaris/{item}/pemeriksaan', [ItemCheckController::class, 'store'])->whereNumber('item')->name('items.checks.store');
    });

    Route::get('/inventaris/{item}', [ItemController::class, 'show'])->whereNumber('item')->name('items.show');
    Route::delete('/inventaris/{item}', [ItemController::class, 'destroy'])
        ->whereNumber('item')->middleware($operator)->name('items.destroy');

    // ---------------- Mutasi barang (stok masuk/keluar)
    Route::get('/mutasi', [StockMovementController::class, 'index'])->name('movements.index');
    Route::get('/mutasi/csv', [StockMovementController::class, 'csv'])->name('movements.csv');
    Route::get('/mutasi/excel', [StockMovementController::class, 'xlsx'])->name('movements.xlsx');
    Route::post('/inventaris/{item}/mutasi', [StockMovementController::class, 'store'])
        ->whereNumber('item')->middleware($kelola)->name('movements.store');

    // ---------------- Peminjaman barang (pemakaian sementara, terpisah dari mutasi dan pengadaan)
    Route::get('/peminjaman', [LoanController::class, 'index'])->name('loans.index');

    Route::middleware($kelola)->group(function () {
        Route::get('/peminjaman/tambah', [LoanController::class, 'create'])->name('loans.create');
        Route::post('/peminjaman', [LoanController::class, 'store'])->name('loans.store');
        Route::post('/peminjaman/{loan}/kembali', [LoanController::class, 'kembali'])->whereNumber('loan')->name('loans.kembali');
    });

    Route::get('/peminjaman/{loan}', [LoanController::class, 'show'])->whereNumber('loan')->name('loans.show');

    // ---------------- Pengadaan
    Route::get('/pengadaan', [ProcurementRequestController::class, 'index'])->name('procurement.index');

    Route::middleware($kelola)->group(function () {
        Route::get('/pengadaan/tambah', [ProcurementRequestController::class, 'create'])->name('procurement.create');
        Route::post('/pengadaan', [ProcurementRequestController::class, 'store'])->name('procurement.store');
        Route::get('/pengadaan/{procurement}/ubah', [ProcurementRequestController::class, 'edit'])->whereNumber('procurement')->name('procurement.edit');
        Route::put('/pengadaan/{procurement}', [ProcurementRequestController::class, 'update'])->whereNumber('procurement')->name('procurement.update');
        Route::post('/pengadaan/{procurement}/terima', [ProcurementRequestController::class, 'terima'])->whereNumber('procurement')->name('procurement.terima');
    });

    Route::get('/pengadaan/{procurement}', [ProcurementRequestController::class, 'show'])->whereNumber('procurement')->name('procurement.show');
    Route::post('/pengadaan/{procurement}/verifikasi', [ProcurementRequestController::class, 'verifikasi'])
        ->whereNumber('procurement')->middleware(RoleMiddleware::class . ':pks')->name('procurement.verifikasi');
    Route::post('/pengadaan/{procurement}/persetujuan', [ProcurementRequestController::class, 'persetujuan'])
        ->whereNumber('procurement')->middleware(RoleMiddleware::class . ':kepsek')->name('procurement.persetujuan');

    // ---------------- Buku induk (biodata dan nilai semester 1-6). Data pribadi: akses dibatasi.
    Route::middleware($kelola)->group(function () {
        Route::get('/buku-induk/tambah', [StudentController::class, 'create'])->name('students.create');
        Route::get('/buku-induk/nis-berikutnya', [StudentController::class, 'nisBerikutnya'])->name('students.nis.next');
        Route::post('/buku-induk', [StudentController::class, 'store'])->name('students.store');
        Route::get('/buku-induk/ekspor', [StudentController::class, 'export'])->name('students.export');
        Route::get('/buku-induk/ekspor-excel', [StudentController::class, 'exportXlsx'])->name('students.export.xlsx');
        Route::get('/buku-induk/impor', [StudentImportController::class, 'form'])->name('students.import.form');
        Route::post('/buku-induk/impor/biodata', [StudentImportController::class, 'importBiodata'])->name('students.import.biodata');
        Route::post('/buku-induk/impor/nilai', [StudentImportController::class, 'importNilai'])->name('students.import.nilai');
        Route::get('/buku-induk/templat/biodata', [StudentImportController::class, 'templateBiodata'])->name('students.template.biodata');
        Route::get('/buku-induk/templat/nilai', [StudentImportController::class, 'templateNilai'])->name('students.template.nilai');
        Route::get('/buku-induk/{student}/ubah', [StudentController::class, 'edit'])->whereNumber('student')->name('students.edit');
        Route::put('/buku-induk/{student}', [StudentController::class, 'update'])->whereNumber('student')->name('students.update');
        Route::get('/buku-induk/{student}/nilai/{semester}', [StudentGradeController::class, 'edit'])->whereNumber(['student', 'semester'])->name('students.grades.edit');
        Route::put('/buku-induk/{student}/nilai/{semester}', [StudentGradeController::class, 'update'])->whereNumber(['student', 'semester'])->name('students.grades.update');
    });

    Route::middleware($lihatSiswa)->group(function () {
        Route::get('/buku-induk', [StudentController::class, 'index'])->name('students.index');
        Route::get('/buku-induk/{student}', [StudentController::class, 'show'])->whereNumber('student')->name('students.show');
        Route::get('/buku-induk/{student}/cetak', [StudentController::class, 'print'])->whereNumber('student')->name('students.print');
    });

    Route::delete('/buku-induk/{student}', [StudentController::class, 'destroy'])
        ->whereNumber('student')->middleware($operator)->name('students.destroy');

    Route::middleware($operator)->group(function () {
        Route::get('/mata-pelajaran', [SubjectController::class, 'index'])->name('subjects.index');
        Route::post('/mata-pelajaran', [SubjectController::class, 'store'])->name('subjects.store');
        Route::put('/mata-pelajaran/{subject}', [SubjectController::class, 'update'])->whereNumber('subject')->name('subjects.update');
        Route::delete('/mata-pelajaran/{subject}', [SubjectController::class, 'destroy'])->whereNumber('subject')->name('subjects.destroy');
    });

    // ---------------- Laporan
    Route::get('/laporan/inventaris', [ReportController::class, 'inventory'])->name('reports.inventory');
    Route::get('/laporan/inventaris/csv', [ReportController::class, 'inventoryCsv'])->name('reports.inventory.csv');
    Route::get('/laporan/inventaris/excel', [ReportController::class, 'inventoryXlsx'])->name('reports.inventory.xlsx');

    // ---------------- Administrasi (operator)
    Route::middleware($operator)->group(function () {
        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/tambah', [UserController::class, 'create'])->name('users.create');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::get('/pengguna/{user}/ubah', [UserController::class, 'edit'])->whereNumber('user')->name('users.edit');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->whereNumber('user')->name('users.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->whereNumber('user')->name('users.destroy');
        Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('logs.index');
    });
});
