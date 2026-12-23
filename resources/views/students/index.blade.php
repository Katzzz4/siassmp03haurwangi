@extends('layouts.app')
@section('title', 'Buku Induk')

@section('content')
@php($kelola = auth()->user()->canManageData())
<x-page-header title="Buku Induk Peserta Didik" subtitle="Biodata dan nilai semester 1 sampai 6. Data hanya dicatat, dicari, dan dicetak.">
    @if ($kelola)
        <a href="{{ route('students.import.form') }}" class="btn btn-secondary"><x-icon name="upload" class="h-4 w-4" /> Impor CSV</a>
        <a href="{{ route('students.export.xlsx', $filters) }}" class="btn btn-secondary"><x-icon name="download" class="h-4 w-4" /> Ekspor Excel</a>
        <a href="{{ route('students.export', $filters) }}" class="btn btn-secondary"><x-icon name="download" class="h-4 w-4" /> CSV</a>
        <a href="{{ route('students.create') }}" class="btn btn-primary"><x-icon name="plus" class="h-4 w-4" /> Tambah Peserta Didik</a>
    @endif
</x-page-header>

<div class="mb-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
    <x-icon name="shield" class="mt-0.5 h-5 w-5 shrink-0" />
    <span>Halaman ini memuat data pribadi peserta didik. Akses hanya untuk operator, staf administrasi, dan kepala sekolah, dan setiap pencetakan serta ekspor dicatat di log aktivitas.</span>
</div>

<form method="GET" action="{{ route('students.index') }}" class="card mb-5 grid gap-3 p-4 md:grid-cols-12">
    <div class="relative md:col-span-5">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama, NIS, atau NISN" class="input pl-9">
    </div>
    <div class="md:col-span-2">
        <select name="tahun_masuk" class="input">
            <option value="">Semua angkatan</option>
            @foreach ($angkatan as $th)
                <option value="{{ $th }}" @selected((string) ($filters['tahun_masuk'] ?? '') === (string) $th)>{{ $th }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <select name="status" class="input">
            <option value="">Semua status</option>
            @foreach (\App\Models\Student::STATUS as $key => $label)
                <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2 md:col-span-3">
        <button type="submit" class="btn btn-primary flex-1"><x-icon name="filter" class="h-4 w-4" /> Cari</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Peserta didik</th>
                    <th class="th">L/P</th>
                    <th class="th">Angkatan</th>
                    <th class="th">Status</th>
                    <th class="th">Kelengkapan nilai</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($students as $s)
                    <tr class="cursor-pointer transition hover:bg-indigo-50/50" data-href="{{ route('students.show', $s) }}">
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-rose-100 text-sm font-bold text-rose-700">{{ strtoupper(substr($s->nama_lengkap, 0, 1)) }}</span>
                                <span>
                                    <span class="block font-semibold text-slate-800">{{ $s->nama_lengkap }}</span>
                                    <span class="block font-mono text-xs text-slate-500">NIS {{ $s->nis }}</span>
                                </span>
                            </div>
                        </td>
                        <td class="td">{{ $s->jenis_kelamin }}</td>
                        <td class="td">{{ $s->tahun_masuk }}</td>
                        <td class="td"><span class="badge {{ $s->statusBadge() }}">{{ $s->statusLabel() }}</span></td>
                        <td class="td">
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-200">
                                    <div class="h-2 rounded-full bg-emerald-500" style="width: {{ round($s->semesters_count / 6 * 100) }}%"></div>
                                </div>
                                <span class="text-xs text-slate-500">{{ $s->semesters_count }}/6 semester</span>
                            </div>
                        </td>
                        <td class="td text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('students.show', $s) }}" class="btn btn-secondary btn-sm"><x-icon name="eye" class="h-4 w-4" /> Detail</a>
                                <a href="{{ route('students.print', $s) }}" target="_blank" class="btn btn-primary btn-sm"><x-icon name="printer" class="h-4 w-4" /> Cetak</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty icon="users" text="Belum ada data peserta didik yang cocok." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $students->links() }}</div>
@endsection
