@extends('layouts.app')
@section('title', 'Pengadaan')

@section('content')
<x-page-header title="Pengadaan Barang" subtitle="Alur pengajuan: dicatat, diverifikasi PKS, disetujui Kepala Sekolah, lalu barang diterima.">
    @if (auth()->user()->canManageData())
        <a href="{{ route('procurement.create') }}" class="btn btn-primary"><x-icon name="plus" class="h-4 w-4" /> Catat Pengajuan</a>
    @endif
</x-page-header>

<form method="GET" action="{{ route('procurement.index') }}" class="card mb-5 grid gap-3 p-4 md:grid-cols-12">
    <div class="relative md:col-span-5">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari barang, pengaju, kode" class="input pl-9">
    </div>
    <div class="md:col-span-4">
        <select name="status" class="input">
            <option value="">Semua status</option>
            @foreach (\App\Models\ProcurementRequest::STATUS as $key => $label)
                <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2 md:col-span-3">
        <button type="submit" class="btn btn-primary flex-1"><x-icon name="filter" class="h-4 w-4" /> Cari</button>
        <a href="{{ route('procurement.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr><th class="th">Pengajuan</th><th class="th">Jumlah</th><th class="th">Pengaju</th><th class="th">Status</th><th class="th">Dicatat</th><th class="th text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($requests as $r)
                    <tr class="cursor-pointer transition hover:bg-indigo-50/50" data-href="{{ route('procurement.show', $r) }}">
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-600"><x-icon name="cart" class="h-5 w-5" /></span>
                                <span>
                                    <span class="block font-semibold text-slate-800">{{ $r->nama_barang }}</span>
                                    <span class="block font-mono text-xs text-slate-500">{{ $r->kode }}</span>
                                </span>
                            </div>
                        </td>
                        <td class="td font-bold">{{ $r->jumlah }}</td>
                        <td class="td">{{ $r->pengaju }}</td>
                        <td class="td"><span class="badge {{ $r->statusBadge() }}">{{ $r->statusLabel() }}</span></td>
                        <td class="td whitespace-nowrap">{{ $r->created_at->format('d-m-Y') }}</td>
                        <td class="td text-right"><a href="{{ route('procurement.show', $r) }}" class="btn btn-secondary btn-sm"><x-icon name="eye" class="h-4 w-4" /> Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty icon="cart" text="Tidak ada pengajuan yang cocok." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $requests->links() }}</div>
@endsection
