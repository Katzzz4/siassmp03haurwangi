@extends('layouts.app')
@section('title', 'Mutasi Barang')

@section('content')
<x-page-header title="Mutasi Barang" subtitle="Riwayat perubahan stok milik sekolah: masuk, keluar, dan koreksi. Peminjaman dicatat di menu Peminjaman.">
    <button type="button" onclick="window.print()" class="btn btn-secondary"><x-icon name="printer" class="h-4 w-4" /> Cetak</button>
    <a href="{{ route('movements.xlsx', $filters) }}" class="btn btn-primary"><x-icon name="download" class="h-4 w-4" /> Ekspor Excel</a>
    <a href="{{ route('movements.csv', $filters) }}" class="btn btn-secondary"><x-icon name="download" class="h-4 w-4" /> CSV</a>
</x-page-header>

<form method="GET" action="{{ route('movements.index') }}" class="card no-print mb-5 grid gap-3 p-4 md:grid-cols-12">
    @if (! empty($filters['item']))
        <input type="hidden" name="item" value="{{ $filters['item'] }}">
    @endif
    <div class="relative md:col-span-3">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama atau kode barang" class="input pl-9">
    </div>
    <div class="md:col-span-2">
        <select name="tipe" class="input">
            <option value="">Semua tipe</option>
            @foreach (\App\Models\StockMovement::TIPE as $key => $label)
                <option value="{{ $key }}" @selected(($filters['tipe'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2"><input type="date" name="dari" value="{{ $filters['dari'] ?? '' }}" title="Dari tanggal" class="input"></div>
    <div class="md:col-span-2"><input type="date" name="sampai" value="{{ $filters['sampai'] ?? '' }}" title="Sampai tanggal" class="input"></div>
    <div class="flex gap-2 md:col-span-3">
        <button type="submit" class="btn btn-primary flex-1"><x-icon name="filter" class="h-4 w-4" /> Terapkan</button>
        <a href="{{ route('movements.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="mb-5 grid grid-cols-3 gap-3">
    <div class="card p-4"><p class="text-xs text-slate-500">Jumlah transaksi</p><p class="text-2xl font-extrabold text-slate-900">{{ $ringkasan['transaksi'] }}</p></div>
    <div class="card p-4"><p class="text-xs text-slate-500">Total unit masuk</p><p class="text-2xl font-extrabold text-emerald-600">{{ $ringkasan['masuk'] }}</p></div>
    <div class="card p-4"><p class="text-xs text-slate-500">Total unit keluar</p><p class="text-2xl font-extrabold text-amber-600">{{ $ringkasan['keluar'] }}</p></div>
</div>

<div class="card overflow-hidden print:ring-0">
    <div class="hidden border-b border-slate-100 p-4 text-center print:block">
        <h2 class="text-lg font-bold">LAPORAN MUTASI BARANG</h2>
        <p class="text-sm">SMPN 03 Haurwangi</p>
        @if ($itemDipilih)
            <p class="text-sm">Barang: {{ $itemDipilih->kode }} {{ $itemDipilih->nama }}</p>
        @endif
        <p class="text-xs text-slate-500">Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>
    </div>
    @if ($itemDipilih)
        <div class="no-print flex items-center justify-between border-b border-slate-100 bg-indigo-50 px-5 py-3 text-sm">
            <span>Menampilkan mutasi untuk <span class="font-semibold">{{ $itemDipilih->kode }} {{ $itemDipilih->nama }}</span></span>
            <a href="{{ route('items.show', $itemDipilih) }}" class="btn btn-secondary btn-sm">Buka barang</a>
        </div>
    @endif
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Tanggal</th><th class="th">Barang</th><th class="th">Tipe</th><th class="th">Jenis</th>
                    <th class="th">Jumlah</th><th class="th">Stok</th><th class="th">Pihak</th><th class="th">Keterangan</th><th class="th">Dicatat oleh</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($movements as $m)
                    <tr class="hover:bg-slate-50">
                        <td class="td whitespace-nowrap">{{ $m->tanggal->format('d-m-Y') }}</td>
                        <td class="td">
                            @if ($m->item)
                                <span class="block font-semibold text-slate-800">{{ $m->item->nama }}</span>
                                <a href="{{ route('items.show', $m->item) }}" class="font-mono text-xs text-indigo-600 hover:underline">{{ $m->item->kode }}</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="td"><span class="badge {{ $m->tipeBadge() }}">{{ \App\Models\StockMovement::TIPE[$m->tipe] ?? $m->tipe }}</span></td>
                        <td class="td">{{ \App\Models\StockMovement::kategoriLabel($m->kategori) }}</td>
                        <td class="td font-bold">{{ $m->jumlah }}</td>
                        <td class="td whitespace-nowrap">{{ $m->stok_sebelum }} &rarr; {{ $m->stok_sesudah }}</td>
                        <td class="td">{{ $m->pihak ?: '-' }}</td>
                        <td class="td">{{ $m->keterangan ?: '-' }}</td>
                        <td class="td">{{ $m->pencatat?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9"><x-empty icon="swap" text="Tidak ada mutasi pada filter ini." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="no-print mt-4 flex flex-wrap items-center gap-4">
    @if ($semua)
        <a href="{{ route('movements.index', $filters) }}" class="btn btn-secondary btn-sm">Tampilkan per halaman</a>
    @else
        {{ $movements->links() }}
        <a href="{{ route('movements.index', array_merge($filters, ['semua' => 1])) }}" class="btn btn-secondary btn-sm">Tampilkan semua (untuk dicetak)</a>
    @endif
</div>
@endsection
