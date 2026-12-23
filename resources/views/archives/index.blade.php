@extends('layouts.app')
@section('title', 'Arsip')

@section('content')
<x-page-header title="Arsip Dokumen" subtitle="Cari, unggah, dan kelola dokumen administrasi sekolah.">
    @if (auth()->user()->canManageData())
        <a href="{{ route('archives.create') }}" class="btn btn-primary"><x-icon name="plus" class="h-4 w-4" /> Tambah Arsip</a>
    @endif
</x-page-header>

<form method="GET" action="{{ route('archives.index') }}" class="card mb-5 grid gap-3 p-4 md:grid-cols-12">
    <div class="relative md:col-span-4">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul, nomor agenda, keterangan" class="input pl-9">
    </div>
    <div class="md:col-span-3">
        <select name="kategori" class="input">
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Archive::KATEGORI as $key => $label)
                <option value="{{ $key }}" @selected(($filters['kategori'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <input type="number" name="tahun" value="{{ $filters['tahun'] ?? '' }}" placeholder="Tahun" min="2000" max="2100" class="input">
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600 md:col-span-1"><input type="checkbox" name="penting" value="1" class="rounded border-slate-300" @checked(! empty($filters['penting']))> Penting</label>
    <div class="flex gap-2 md:col-span-2">
        <button type="submit" class="btn btn-primary flex-1"><x-icon name="filter" class="h-4 w-4" /> Cari</button>
        <a href="{{ route('archives.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Nomor agenda</th>
                    <th class="th">Dokumen</th>
                    <th class="th">Kategori</th>
                    <th class="th">Tanggal</th>
                    <th class="th">Status</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($archives as $a)
                    <tr class="cursor-pointer transition hover:bg-indigo-50/50" data-href="{{ route('archives.show', $a) }}">
                        <td class="td whitespace-nowrap font-mono text-xs text-slate-500">{{ $a->nomor_agenda }}</td>
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600"><x-icon name="file" class="h-5 w-5" /></span>
                                <span>
                                    <span class="block font-semibold text-slate-800">{{ $a->judul }}</span>
                                    @if ($a->kelas || $a->tahun_ajaran)
                                        <span class="block text-xs text-slate-500">{{ $a->kelas }} {{ $a->tahun_ajaran }}</span>
                                    @endif
                                </span>
                            </div>
                        </td>
                        <td class="td"><span class="badge bg-slate-100 text-slate-700">{{ $a->kategoriLabel() }}</span></td>
                        <td class="td whitespace-nowrap">{{ $a->tanggal_dokumen->format('d-m-Y') }}</td>
                        <td class="td">
                            <div class="flex flex-wrap gap-1">
                                @if ($a->is_penting)
                                    <span class="badge bg-amber-100 text-amber-800">Penting</span>
                                    @if ($a->disposisi_at)
                                        <span class="badge bg-emerald-100 text-emerald-800">Sudah didisposisi</span>
                                    @endif
                                @endif
                                @if (! $a->file_path)
                                    <span class="badge bg-slate-100 text-slate-500">Tanpa berkas</span>
                                @endif
                            </div>
                        </td>
                        <td class="td text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('archives.show', $a) }}" class="btn btn-secondary btn-sm"><x-icon name="eye" class="h-4 w-4" /> Detail</a>
                                @if ($a->file_path)
                                    <a href="{{ route('archives.download', $a) }}" class="btn btn-primary btn-sm"><x-icon name="download" class="h-4 w-4" /> Unduh</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty icon="folder" text="Tidak ada arsip yang cocok dengan pencarian." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $archives->links() }}</div>
@endsection
