@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
@php
    $u = auth()->user();
    $aksi = [];
    if ($u->canManageData()) {
        $aksi[] = ['Tambah Arsip', 'archives.create', 'folder', 'from-indigo-500 to-indigo-600'];
        $aksi[] = ['Tambah Barang', 'items.create', 'box', 'from-sky-500 to-sky-600'];
        $aksi[] = ['Catat Pengajuan', 'procurement.create', 'cart', 'from-violet-500 to-violet-600'];
        $aksi[] = ['Catat Peminjaman', 'loans.create', 'loan', 'from-blue-500 to-blue-600'];
    }
    $aksi[] = ['Riwayat Mutasi', 'movements.index', 'swap', 'from-emerald-500 to-emerald-600'];
    $aksi[] = ['Laporan Inventaris', 'reports.inventory', 'report', 'from-amber-500 to-amber-600'];
    if ($u->hasRole('operator', 'staf', 'kepsek')) {
        $aksi[] = ['Buku Induk', 'students.index', 'book', 'from-rose-500 to-rose-600'];
    }
    $tiles = [
        ['Total arsip', $stats['arsip_total'], $stats['arsip_bulan_ini'] . ' ditambahkan bulan ini', 'folder', 'bg-indigo-100 text-indigo-600'],
        ['Jenis barang', $stats['barang_jenis'], $stats['barang_unit'] . ' unit seluruhnya', 'box', 'bg-sky-100 text-sky-600'],
        ['Barang rusak', $stats['barang_rusak'], 'jenis barang kondisi rusak', 'alert', 'bg-rose-100 text-rose-600'],
        ['Stok menipis', $stats['stok_menipis'], 'di bawah stok minimum', 'swap', 'bg-amber-100 text-amber-600'],
        ['Mutasi bulan ini', $stats['mutasi_bulan_ini'], 'masuk, keluar, koreksi', 'clock', 'bg-emerald-100 text-emerald-600'],
        ['Data tidak sesuai', $stats['tidak_sesuai'], 'hasil pemeriksaan 30 hari', 'check-circle', 'bg-violet-100 text-violet-600'],
        ['Sedang dipinjam', $stats['dipinjam_unit'], $stats['dipinjam_aktif'] . ' peminjaman, ' . $stats['pinjam_terlambat'] . ' terlambat', 'loan', 'bg-blue-100 text-blue-600'],
    ];
    $lihatArsip = $u->hasRole('operator', 'staf', 'kepsek');
    if (! $lihatArsip) {
        array_shift($tiles); // PKS tidak berperan dalam proses arsip
    }
    if (isset($stats['siswa_total'])) {
        $tiles[] = ['Peserta didik', $stats['siswa_total'], $stats['siswa_lengkap'] . ' buku induk lengkap (6 semester)', 'users', 'bg-rose-100 text-rose-600'];
    }
@endphp

<div class="relative mb-7 overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950 to-violet-900 p-6 text-white shadow-lg sm:p-7">
    <div class="pointer-events-none absolute inset-0 opacity-60"
         style="background-image:linear-gradient(rgba(255,255,255,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.06) 1px,transparent 1px);background-size:48px 48px;-webkit-mask-image:radial-gradient(ellipse at 20% 20%,#000 15%,transparent 75%);mask-image:radial-gradient(ellipse at 20% 20%,#000 15%,transparent 75%)"></div>
    <div class="pointer-events-none absolute -left-24 -top-20 h-64 w-64 rounded-full bg-indigo-500/25 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-16 h-64 w-64 rounded-full bg-violet-500/25 blur-3xl"></div>
    <div class="relative">
    <p class="text-sm text-indigo-200">{{ now()->format('d-m-Y') }}</p>
    <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Selamat datang, {{ $u->name }}</h1>
    <p class="mt-1 text-sm text-slate-300">{{ $u->roleLabel() }} &middot; SMPN 03 Haurwangi</p>

    <div class="mt-6 flex flex-wrap gap-3">
        @foreach ($aksi as [$label, $route, $icon, $grad])
            <a href="{{ route($route) }}" class="inline-flex items-center gap-3 rounded-2xl bg-white/10 py-2.5 pl-2.5 pr-5 text-sm font-semibold ring-1 ring-white/15 transition hover:bg-white/20">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-400 to-violet-500 text-white shadow"><x-icon :name="$icon" class="h-5 w-5" /></span>
                {{ $label }}
            </a>
        @endforeach
    </div>
    </div>
</div>

@if (count($tugas) > 0)
    <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500">Perlu tindakan Anda</h2>
    <div class="mb-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($tugas as [$label, $jumlah, $url])
            <a href="{{ $url }}" class="card group flex items-center justify-between gap-3 px-4 py-4 transition hover:-translate-y-0.5 hover:shadow-md">
                <span class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-lg font-extrabold {{ $jumlah > 0 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-400' }}">{{ $jumlah }}</span>
                    <span class="text-sm font-medium leading-snug text-slate-700">{{ $label }}</span>
                </span>
                <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-indigo-500" />
            </a>
        @endforeach
    </div>
@endif

<h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500">Ringkasan</h2>
<div class="mb-8 grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">
    @foreach ($tiles as [$label, $angka, $ket, $icon, $warna])
        <div class="card flex items-center gap-4 px-4 py-4">
            <span class="flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-xl {{ $warna }}"><x-icon :name="$icon" class="h-6 w-6" /></span>
            <div class="min-w-0">
                <p class="text-xs text-slate-500">{{ $label }}</p>
                <p class="text-2xl font-extrabold leading-tight text-slate-900">{{ $angka }}</p>
                <p class="text-xs leading-snug text-slate-400">{{ $ket }}</p>
            </div>
        </div>
    @endforeach
</div>

<div class="grid gap-6 {{ $lihatArsip ? 'lg:grid-cols-2' : '' }}">
    @if ($lihatArsip)
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 class="flex items-center gap-2 font-semibold text-slate-900"><x-icon name="folder" class="h-5 w-5 text-indigo-600" /> Arsip terbaru</h2>
            <a href="{{ route('archives.index') }}" class="btn btn-secondary btn-sm">Semua arsip</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($arsipTerbaru as $a)
                <a href="{{ route('archives.show', $a) }}" class="flex items-center justify-between gap-3 px-5 py-3 transition hover:bg-slate-50">
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold text-slate-800">{{ $a->judul }}</span>
                        <span class="block text-xs text-slate-500">{{ $a->nomor_agenda }} &middot; {{ $a->kategoriLabel() }} &middot; {{ $a->tanggal_dokumen->format('d-m-Y') }}</span>
                    </span>
                    <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300" />
                </a>
            @empty
                <x-empty icon="folder" text="Belum ada arsip." />
            @endforelse
        </div>
    </div>
    @endif

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 class="flex items-center gap-2 font-semibold text-slate-900"><x-icon name="cart" class="h-5 w-5 text-violet-600" /> Pengajuan terbaru</h2>
            <a href="{{ route('procurement.index') }}" class="btn btn-secondary btn-sm">Semua pengajuan</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($pengajuanTerbaru as $p)
                <a href="{{ route('procurement.show', $p) }}" class="flex items-center justify-between gap-3 px-5 py-3 transition hover:bg-slate-50">
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold text-slate-800">{{ $p->nama_barang }} ({{ $p->jumlah }})</span>
                        <span class="block text-xs text-slate-500">{{ $p->kode }} &middot; {{ $p->pengaju }}</span>
                    </span>
                    <span class="badge shrink-0 {{ $p->statusBadge() }}">{{ $p->statusLabel() }}</span>
                </a>
            @empty
                <x-empty icon="cart" text="Belum ada pengajuan." />
            @endforelse
        </div>
    </div>
</div>
@endsection
