@extends('layouts.app')
@section('title', 'Peminjaman')

@section('content')
<x-page-header title="Peminjaman Barang" subtitle="Pemakaian sementara barang oleh guru atau unit. Barang tetap milik sekolah dan harus dikembalikan.">
    @if (auth()->user()->canManageData())
        <a href="{{ route('loans.create') }}" class="btn btn-primary"><x-icon name="plus" class="h-4 w-4" /> Catat Peminjaman</a>
    @endif
</x-page-header>

<div class="mb-5 grid gap-3 sm:grid-cols-3">
    <a href="{{ route('loans.index', ['status' => 'aktif']) }}" class="card flex items-center gap-4 px-4 py-4 transition hover:-translate-y-0.5 hover:shadow-md">
        <span class="flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600"><x-icon name="loan" class="h-6 w-6" /></span>
        <span>
            <span class="block text-xs text-slate-500">Sedang dipinjam</span>
            <span class="block text-2xl font-extrabold leading-tight text-slate-900">{{ $ringkasan['aktif'] }}</span>
            <span class="block text-xs text-slate-400">{{ $ringkasan['unit'] }} unit di luar sekolah</span>
        </span>
    </a>
    <a href="{{ route('loans.index', ['status' => 'terlambat']) }}" class="card flex items-center gap-4 px-4 py-4 transition hover:-translate-y-0.5 hover:shadow-md">
        <span class="flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600"><x-icon name="alert" class="h-6 w-6" /></span>
        <span>
            <span class="block text-xs text-slate-500">Terlambat dikembalikan</span>
            <span class="block text-2xl font-extrabold leading-tight text-slate-900">{{ $ringkasan['terlambat'] }}</span>
            <span class="block text-xs text-slate-400">melewati tanggal rencana kembali</span>
        </span>
    </a>
    <a href="{{ route('loans.index', ['status' => 'dikembalikan']) }}" class="card flex items-center gap-4 px-4 py-4 transition hover:-translate-y-0.5 hover:shadow-md">
        <span class="flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600"><x-icon name="check-circle" class="h-6 w-6" /></span>
        <span>
            <span class="block text-xs text-slate-500">Sudah dikembalikan</span>
            <span class="block text-2xl font-extrabold leading-tight text-slate-900">{{ $ringkasan['selesai'] }}</span>
            <span class="block text-xs text-slate-400">riwayat peminjaman selesai</span>
        </span>
    </a>
</div>

<form method="GET" action="{{ route('loans.index') }}" class="card mb-5 grid gap-3 p-4 md:grid-cols-12">
    @if (! empty($filters['item']))
        <input type="hidden" name="item" value="{{ $filters['item'] }}">
    @endif
    <div class="relative md:col-span-5">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari peminjam, barang, atau kode" class="input pl-9">
    </div>
    <div class="md:col-span-4">
        <select name="status" class="input">
            <option value="">Semua status</option>
            <option value="aktif" @selected(($filters['status'] ?? '') === 'aktif')>Belum dikembalikan</option>
            <option value="terlambat" @selected(($filters['status'] ?? '') === 'terlambat')>Terlambat</option>
            <option value="dikembalikan" @selected(($filters['status'] ?? '') === 'dikembalikan')>Sudah dikembalikan</option>
        </select>
    </div>
    <div class="flex gap-2 md:col-span-3">
        <button type="submit" class="btn btn-primary flex-1"><x-icon name="filter" class="h-4 w-4" /> Cari</button>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

@if ($itemDipilih)
    <p class="mb-4 text-sm text-slate-600">Menampilkan peminjaman untuk <span class="font-semibold text-slate-800">{{ $itemDipilih->nama }}</span>. <a href="{{ route('loans.index') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Tampilkan semua</a></p>
@endif

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr><th class="th">Peminjaman</th><th class="th">Peminjam</th><th class="th">Jumlah</th><th class="th">Tanggal pinjam</th><th class="th">Rencana kembali</th><th class="th">Status</th><th class="th text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($loans as $l)
                    <tr class="cursor-pointer transition hover:bg-indigo-50/50" data-href="{{ route('loans.show', $l) }}">
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600"><x-icon name="loan" class="h-5 w-5" /></span>
                                <span>
                                    <span class="block font-semibold text-slate-800">{{ $l->item->nama }}</span>
                                    <span class="block font-mono text-xs text-slate-500">{{ $l->kode }}</span>
                                </span>
                            </div>
                        </td>
                        <td class="td">{{ $l->peminjam }}</td>
                        <td class="td font-bold">{{ $l->jumlah }}</td>
                        <td class="td whitespace-nowrap">{{ $l->tanggal_pinjam->format('d-m-Y') }}</td>
                        <td class="td whitespace-nowrap">
                            {{ $l->tanggal_rencana_kembali->format('d-m-Y') }}
                            @if ($l->lewatTempo())
                                <span class="block text-xs font-semibold text-rose-600">{{ $l->hariTerlambat() }} hari lewat</span>
                            @endif
                        </td>
                        <td class="td"><span class="badge {{ $l->statusBadge() }}">{{ $l->statusLabel() }}</span></td>
                        <td class="td text-right"><a href="{{ route('loans.show', $l) }}" class="btn btn-secondary btn-sm"><x-icon name="eye" class="h-4 w-4" /> Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7"><x-empty icon="loan" text="Tidak ada peminjaman yang cocok." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $loans->links() }}</div>
@endsection
