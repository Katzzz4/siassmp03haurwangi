@extends('layouts.app')
@section('title', 'Inventaris')

@section('content')
<x-page-header title="Inventaris Barang" subtitle="Pantau stok, kondisi, dan hasil pemeriksaan barang milik sekolah.">
    @if (auth()->user()->canManageData())
        <a href="{{ route('items.create') }}" class="btn btn-primary"><x-icon name="plus" class="h-4 w-4" /> Tambah Barang</a>
    @endif
</x-page-header>

<form method="GET" action="{{ route('items.index') }}" class="card mb-5 grid gap-3 p-4 md:grid-cols-12">
    <div class="relative md:col-span-4">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama, kode, lokasi" class="input pl-9">
    </div>
    <div class="md:col-span-4">
        <select name="kategori" class="input">
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Item::KATEGORI as $kat)
                <option value="{{ $kat }}" @selected(($filters['kategori'] ?? '') === $kat)>{{ $kat }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-4">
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
    <label class="flex items-center gap-2 text-sm text-slate-600 md:col-span-2"><input type="checkbox" name="menipis" value="1" class="rounded border-slate-300" @checked(! empty($filters['menipis']))> Menipis</label>
    <div class="flex gap-2 md:col-span-4">
        <button type="submit" class="btn btn-primary flex-1"><x-icon name="filter" class="h-4 w-4" /> Cari</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Barang</th>
                    <th class="th">Kategori / Jenis</th>
                    <th class="th">Stok</th>
                    <th class="th">Kondisi</th>
                    <th class="th">Izin pinjam</th>
                    <th class="th">Lokasi</th>
                    <th class="th">Pemeriksaan terakhir</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($items as $i)
                    <tr class="cursor-pointer transition hover:bg-indigo-50/50" data-href="{{ route('items.show', $i) }}">
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-600"><x-icon name="box" class="h-5 w-5" /></span>
                                <span>
                                    <span class="block font-semibold text-slate-800">{{ $i->nama }}</span>
                                    <span class="block font-mono text-xs text-slate-500">{{ $i->kode }}</span>
                                </span>
                            </div>
                        </td>
                        <td class="td">{{ $i->kategori }}<span class="block text-xs text-slate-500">{{ $i->jenis ?? '-' }}</span></td>
                        <td class="td whitespace-nowrap">
                            <span class="text-base font-bold text-slate-900">{{ $i->jumlah }}</span>
                            @if ($i->stokMenipis())
                                <span class="badge ml-1 bg-rose-100 text-rose-800">Menipis</span>
                            @endif
                            @if ($i->jumlahDipinjam() > 0)
                                <span class="block text-xs font-medium text-blue-700">{{ $i->jumlahDipinjam() }} dipinjam</span>
                            @endif
                        </td>
                        <td class="td"><span class="badge {{ $i->kondisiBadge() }}">{{ $i->kondisiLabel() }}</span></td>
                        <td class="td"><span class="badge {{ $i->izinPinjamBadge() }}">{{ $i->izinPinjamLabel() }}</span></td>
                        <td class="td">{{ $i->lokasi }}</td>
                        <td class="td whitespace-nowrap">
                            @if ($i->latestCheck)
                                <span class="mr-1 text-xs text-slate-500">{{ $i->latestCheck->tanggal_periksa->format('d-m-Y') }}</span>
                                @if ($i->latestCheck->sesuai)
                                    <span class="badge bg-emerald-100 text-emerald-800">Sesuai</span>
                                @else
                                    <span class="badge bg-rose-100 text-rose-800">Tidak sesuai</span>
                                @endif
                            @else
                                <span class="text-xs text-slate-400">Belum diperiksa</span>
                            @endif
                        </td>
                        <td class="td text-right"><a href="{{ route('items.show', $i) }}" class="btn btn-secondary btn-sm"><x-icon name="eye" class="h-4 w-4" /> Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8"><x-empty icon="box" text="Tidak ada barang yang cocok dengan pencarian." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
