@extends('layouts.app')
@section('title', 'Laporan Inventaris')

@section('content')
<x-page-header title="Laporan Inventaris" subtitle="Ringkasan stok, kondisi, dan hasil pemeriksaan barang.">
    <button type="button" onclick="window.print()" class="btn btn-secondary"><x-icon name="printer" class="h-4 w-4" /> Cetak</button>
    <a href="{{ route('reports.inventory.xlsx', $filters) }}" class="btn btn-primary"><x-icon name="download" class="h-4 w-4" /> Ekspor Excel</a>
    <a href="{{ route('reports.inventory.csv', $filters) }}" class="btn btn-secondary"><x-icon name="download" class="h-4 w-4" /> CSV</a>
</x-page-header>

<form method="GET" action="{{ route('reports.inventory') }}" class="card no-print mb-5 grid gap-3 p-4 md:grid-cols-12">
    <div class="md:col-span-3">
        <select name="kategori" class="input">
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Item::KATEGORI as $kat)
                <option value="{{ $kat }}" @selected(($filters['kategori'] ?? '') === $kat)>{{ $kat }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-3">
        <select name="jenis" class="input">
            <option value="">Semua jenis</option>
            @foreach (\App\Models\Item::JENIS as $kat => $daftar)
                <optgroup label="{{ $kat }}">
                    @foreach ($daftar as $j)
                        <option value="{{ $j }}" @selected(($filters['jenis'] ?? '') === $j)>{{ $j }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-3">
        <select name="kondisi" class="input">
            <option value="">Semua kondisi</option>
            @foreach (\App\Models\Item::KONDISI as $key => $label)
                <option value="{{ $key }}" @selected(($filters['kondisi'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-3">
        <select name="pinjam" class="input">
            <option value="">Semua izin peminjaman</option>
            <option value="1" @selected(($filters['pinjam'] ?? '') === '1')>Boleh dipinjamkan</option>
            <option value="0" @selected(($filters['pinjam'] ?? '') === '0')>Tidak boleh dipinjamkan</option>
        </select>
    </div>
    <div class="md:col-span-6"><input type="text" name="lokasi" value="{{ $filters['lokasi'] ?? '' }}" placeholder="Lokasi" class="input"></div>
    <div class="flex gap-2 md:col-span-6">
        <button type="submit" class="btn btn-primary flex-1"><x-icon name="filter" class="h-4 w-4" /> Terapkan</button>
        <a href="{{ route('reports.inventory') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="card p-6 print:ring-0">
    <div class="mb-5 text-center">
        <h2 class="text-lg font-bold">LAPORAN INVENTARIS BARANG</h2>
        <p class="text-sm">SMPN 03 Haurwangi</p>
        <p class="text-xs text-slate-500">Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <div class="mb-5 grid grid-cols-2 gap-3 text-sm md:grid-cols-6">
        <div class="field-box"><p class="text-xs text-slate-500">Jenis barang</p><p class="text-xl font-extrabold">{{ $ringkasan['jenis'] }}</p></div>
        <div class="field-box"><p class="text-xs text-slate-500">Total unit</p><p class="text-xl font-extrabold">{{ $ringkasan['unit'] }}</p></div>
        <div class="field-box"><p class="text-xs text-slate-500">Kondisi baik</p><p class="text-xl font-extrabold text-emerald-600">{{ $ringkasan['baik'] }}</p></div>
        <div class="field-box"><p class="text-xs text-slate-500">Kondisi rusak</p><p class="text-xl font-extrabold text-rose-600">{{ $ringkasan['rusak'] }}</p></div>
        <div class="field-box"><p class="text-xs text-slate-500">Data tidak sesuai</p><p class="text-xl font-extrabold text-amber-600">{{ $ringkasan['tidak_sesuai'] }}</p></div>
        <div class="field-box"><p class="text-xs text-slate-500">Belum diperiksa</p><p class="text-xl font-extrabold text-slate-600">{{ $ringkasan['belum_diperiksa'] }}</p></div>
    </div>

    <div class="overflow-x-auto rounded-xl ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr><th class="th">No</th><th class="th">Kode</th><th class="th">Nama barang</th><th class="th">Kategori</th><th class="th">Jenis</th><th class="th">Izin pinjam</th><th class="th">Stok</th><th class="th">Kondisi</th><th class="th">Lokasi</th><th class="th">Pemeriksaan terakhir</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($items as $i)
                    <tr>
                        <td class="td">{{ $loop->iteration }}</td>
                        <td class="td font-mono text-xs">{{ $i->kode }}</td>
                        <td class="td font-semibold">{{ $i->nama }}</td>
                        <td class="td">{{ $i->kategori }}</td>
                        <td class="td">{{ $i->jenis ?? '-' }}</td>
                        <td class="td">{{ $i->izinPinjamLabel() }}</td>
                        <td class="td font-bold">{{ $i->jumlah }}</td>
                        <td class="td">{{ $i->kondisiLabel() }}</td>
                        <td class="td">{{ $i->lokasi }}</td>
                        <td class="td">
                            @if ($i->latestCheck)
                                {{ $i->latestCheck->tanggal_periksa->format('d-m-Y') }} ({{ $i->latestCheck->sesuai ? 'sesuai' : 'tidak sesuai' }})
                            @else
                                Belum diperiksa
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10"><x-empty icon="report" text="Tidak ada data." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 text-sm">
        <p class="mb-2 font-semibold">Ringkasan pengajuan pengadaan</p>
        <div class="flex flex-wrap gap-2">
            @foreach (\App\Models\ProcurementRequest::STATUS as $key => $label)
                <span class="badge bg-slate-100 text-slate-700">{{ $label }}: {{ $pengadaan[$key] ?? 0 }}</span>
            @endforeach
        </div>
    </div>
</div>
@endsection
