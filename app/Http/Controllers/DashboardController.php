<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Item;
use App\Models\ItemCheck;
use App\Models\Loan;
use App\Models\ProcurementRequest;
use App\Models\StockMovement;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $status = ProcurementRequest::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'arsip_total' => Archive::count(),
            'arsip_bulan_ini' => Archive::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)->count(),
            'penting_belum' => Archive::where('is_penting', true)->whereNull('disposisi_at')->count(),
            'barang_jenis' => Item::count(),
            'barang_unit' => (int) Item::sum('jumlah'),
            'barang_rusak' => Item::where('kondisi', '!=', 'baik')->count(),
            'stok_menipis' => Item::where('stok_minimum', '>', 0)->whereColumn('jumlah', '<=', 'stok_minimum')->count(),
            'dipinjam_unit' => (int) Loan::aktif()->sum('jumlah'),
            'dipinjam_aktif' => Loan::aktif()->count(),
            'pinjam_terlambat' => Loan::terlambat()->count(),
            'mutasi_bulan_ini' => StockMovement::whereYear('tanggal', now()->year)->whereMonth('tanggal', now()->month)->count(),
            'tidak_sesuai' => ItemCheck::where('sesuai', false)
                ->where('tanggal_periksa', '>=', now()->subDays(30)->toDateString())->count(),
        ];

        // Data pribadi: statistik buku induk hanya untuk peran yang berhak.
        if ($user->hasRole('operator', 'staf', 'kepsek')) {
            $stats['siswa_total'] = Student::count();
            $stats['siswa_lengkap'] = Student::has('semesters', '>=', Student::JUMLAH_SEMESTER)->count();
        }

        // Daftar pekerjaan menurut peran pengguna
        $tugas = [];
        if ($user->hasRole('pks')) {
            $tugas[] = ['Pengajuan menunggu verifikasi', (int) ($status['diajukan'] ?? 0), route('procurement.index', ['status' => 'diajukan'])];
        }
        if ($user->hasRole('kepsek')) {
            $tugas[] = ['Pengajuan menunggu persetujuan', (int) ($status['diverifikasi'] ?? 0), route('procurement.index', ['status' => 'diverifikasi'])];
            $tugas[] = ['Arsip penting belum didisposisi', $stats['penting_belum'], route('archives.index', ['penting' => 1])];
        }
        if ($user->canManageData()) {
            $tugas[] = ['Pengajuan ditolak (perlu diperbaiki)', (int) ($status['ditolak'] ?? 0), route('procurement.index', ['status' => 'ditolak'])];
            $tugas[] = ['Barang dengan stok menipis', $stats['stok_menipis'], route('items.index', ['menipis' => 1])];
            $tugas[] = ['Peminjaman terlambat (belum dikembalikan)', $stats['pinjam_terlambat'], route('loans.index', ['status' => 'terlambat'])];
            $tugas[] = ['Pengajuan disetujui (menunggu barang diterima)', (int) ($status['disetujui'] ?? 0), route('procurement.index', ['status' => 'disetujui'])];
        }

        return view('dashboard', [
            'stats' => $stats,
            'status' => $status,
            'tugas' => $tugas,
            // PKS tidak berperan dalam proses arsip.
            'arsipTerbaru' => $user->hasRole('operator', 'staf', 'kepsek') ? Archive::latest()->take(5)->get() : collect(),
            'pengajuanTerbaru' => ProcurementRequest::latest()->take(5)->get(),
        ]);
    }
}
