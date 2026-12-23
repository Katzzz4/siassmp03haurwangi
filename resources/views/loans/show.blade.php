@extends('layouts.app')
@section('title', 'Detail Peminjaman')

@section('content')
<div class="mx-auto max-w-4xl">
    <x-page-header title="Detail Peminjaman" subtitle="Rincian peminjaman dan pencatatan pengembalian barang.">
        <a href="{{ route('loans.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
    </x-page-header>

    @if ($loan->lewatTempo())
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <x-icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" />
            <span>Barang ini terlambat dikembalikan <strong>{{ $loan->hariTerlambat() }} hari</strong> dari tanggal rencana kembali ({{ $loan->tanggal_rencana_kembali->format('d-m-Y') }}).</span>
        </div>
    @endif

    <div class="card mb-6 p-5">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><x-icon name="loan" class="h-6 w-6" /></span>
                <div>
                    <p class="font-mono text-xs text-slate-500">{{ $loan->kode }}</p>
                    <h2 class="text-lg font-extrabold text-slate-900">
                        <a href="{{ route('items.show', $loan->item) }}" class="hover:text-indigo-600">{{ $loan->item->nama }}</a>
                        <span class="text-slate-400">&times;</span> {{ $loan->jumlah }}
                    </h2>
                </div>
            </div>
            <span class="badge {{ $loan->statusBadge() }}">{{ $loan->statusLabel() }}</span>
        </div>

        <dl class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <div class="field-box"><dt class="text-xs text-slate-500">Peminjam</dt><dd class="font-semibold">{{ $loan->peminjam }}</dd></div>
            <div class="field-box"><dt class="text-xs text-slate-500">Tanggal pinjam</dt><dd class="font-semibold">{{ $loan->tanggal_pinjam->format('d-m-Y') }}</dd></div>
            <div class="field-box"><dt class="text-xs text-slate-500">Rencana kembali</dt><dd class="font-semibold">{{ $loan->tanggal_rencana_kembali->format('d-m-Y') }}</dd></div>
            <div class="field-box sm:col-span-2 lg:col-span-3"><dt class="text-xs text-slate-500">Keperluan</dt><dd class="font-semibold">{{ $loan->keperluan ?: '-' }}</dd></div>
            <div class="field-box"><dt class="text-xs text-slate-500">Dicatat oleh</dt><dd class="font-semibold">{{ $loan->pencatat?->name ?? '-' }}</dd></div>
            @if (! $loan->masihDipinjam())
                <div class="field-box"><dt class="text-xs text-slate-500">Tanggal kembali</dt><dd class="font-semibold">{{ $loan->tanggal_kembali?->format('d-m-Y') }}</dd></div>
                <div class="field-box"><dt class="text-xs text-slate-500">Kondisi saat kembali</dt><dd class="font-semibold">{{ \App\Models\Item::KONDISI[$loan->kondisi_kembali] ?? '-' }}</dd></div>
                <div class="field-box"><dt class="text-xs text-slate-500">Diterima oleh</dt><dd class="font-semibold">{{ $loan->penerima?->name ?? '-' }}</dd></div>
                <div class="field-box sm:col-span-2"><dt class="text-xs text-slate-500">Catatan pengembalian</dt><dd class="font-semibold">{{ $loan->catatan_kembali ?: '-' }}</dd></div>
            @endif
        </dl>
    </div>

    @if ($loan->masihDipinjam() && auth()->user()->canManageData())
        <div class="card p-5">
            <h3 class="mb-1 text-base font-bold text-slate-900">Catat pengembalian</h3>
            <p class="mb-4 text-sm text-slate-500">Setelah dicatat, jumlah barang yang tersedia bertambah kembali.</p>
            <form method="POST" action="{{ route('loans.kembali', $loan) }}" class="grid gap-x-4 gap-y-4 md:grid-cols-2">
                @csrf
                <div>
                    <label class="label" for="tanggal_kembali">Tanggal kembali</label>
                    <input id="tanggal_kembali" name="tanggal_kembali" type="date" required min="{{ $loan->tanggal_pinjam->toDateString() }}" max="{{ now()->toDateString() }}" value="{{ old('tanggal_kembali', now()->toDateString()) }}" class="input">
                </div>
                <div>
                    <label class="label" for="kondisi_kembali">Kondisi saat kembali</label>
                    <select id="kondisi_kembali" name="kondisi_kembali" required class="input">
                        @foreach (\App\Models\Item::KONDISI as $key => $label)
                            <option value="{{ $key }}" @selected(old('kondisi_kembali', 'baik') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="label" for="catatan_kembali">Catatan</label>
                    <input id="catatan_kembali" name="catatan_kembali" type="text" maxlength="255" placeholder="Opsional, mis. kabel kurang satu" value="{{ old('catatan_kembali') }}" class="input">
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Catat pengembalian</button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection
