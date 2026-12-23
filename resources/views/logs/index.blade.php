@extends('layouts.app')
@section('title', 'Log Aktivitas')

@section('content')
<x-page-header title="Log Aktivitas" subtitle="Jejak tindakan pengguna di dalam sistem." />

<form method="GET" action="{{ route('logs.index') }}" class="card mb-5 grid gap-3 p-4 md:grid-cols-12">
    <div class="relative md:col-span-5">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari deskripsi" class="input pl-9">
    </div>
    <div class="md:col-span-4"><input type="text" name="aksi" value="{{ $filters['aksi'] ?? '' }}" placeholder="Awalan aksi, mis. arsip_" class="input"></div>
    <div class="flex gap-2 md:col-span-3">
        <button type="submit" class="btn btn-primary flex-1"><x-icon name="filter" class="h-4 w-4" /> Cari</button>
        <a href="{{ route('logs.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50"><tr><th class="th">Waktu</th><th class="th">Pengguna</th><th class="th">Aksi</th><th class="th">Keterangan</th><th class="th">IP</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="td whitespace-nowrap text-xs text-slate-500">{{ $log->created_at->format('d-m-Y H:i') }}</td>
                        <td class="td font-medium">{{ $log->user?->name ?? '-' }}</td>
                        <td class="td"><span class="badge bg-slate-100 font-mono text-slate-700">{{ $log->aksi }}</span></td>
                        <td class="td">{{ $log->deskripsi }}</td>
                        <td class="td text-xs text-slate-500">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-empty icon="clock" text="Belum ada aktivitas." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
