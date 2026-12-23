@extends('layouts.app')
@section('title', $student->nama_lengkap)

@section('content')
@php($kelola = auth()->user()->canManageData())
<div class="card mb-6 p-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-start gap-4">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-2xl font-extrabold text-rose-700">{{ strtoupper(substr($student->nama_lengkap, 0, 1)) }}</span>
            <div>
                <p class="font-mono text-xs text-slate-500">NIS {{ $student->nis }}@if ($student->nisn) &middot; NISN {{ $student->nisn }}@endif</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $student->nama_lengkap }}</h1>
                <div class="mt-2 flex flex-wrap gap-2">
                    <span class="badge {{ $student->statusBadge() }}">{{ $student->statusLabel() }}</span>
                    <span class="badge bg-slate-100 text-slate-700">Angkatan {{ $student->tahun_masuk }}</span>
                    <span class="badge bg-emerald-100 text-emerald-800">{{ $student->semesters->count() }}/6 semester terisi</span>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('students.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
            <a href="{{ route('students.print', $student) }}" target="_blank" class="btn btn-primary"><x-icon name="printer" class="h-4 w-4" /> Cetak buku induk</a>
            @if ($kelola)
                <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary"><x-icon name="pencil" class="h-4 w-4" /> Ubah</a>
            @endif
            @if (auth()->user()->hasRole('operator'))
                <form method="POST" action="{{ route('students.destroy', $student) }}" data-confirm data-confirm-title="Hapus peserta didik?" data-confirm-message="Data induk beserta seluruh nilai peserta didik ini akan dihapus permanen." data-confirm-name="{{ $student->nama_lengkap }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger"><x-icon name="trash" class="h-4 w-4" /> Hapus</button>
                </form>
            @endif
        </div>
    </div>
</div>

<div class="card mb-6 p-6">
    <h2 class="mb-4 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="users" class="h-5 w-5 text-rose-600" /> Biodata</h2>
    <dl class="grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
        <div class="field-box"><dt class="text-xs text-slate-500">Jenis kelamin</dt><dd class="font-semibold">{{ $student->jkLabel() }}</dd></div>
        <div class="field-box"><dt class="text-xs text-slate-500">Tempat, tanggal lahir</dt><dd class="font-semibold">{{ $student->tempat_lahir }}, {{ $student->tanggal_lahir->format('d-m-Y') }}</dd></div>
        <div class="field-box"><dt class="text-xs text-slate-500">Agama</dt><dd class="font-semibold">{{ $student->agama ?: '-' }}</dd></div>
        <div class="field-box sm:col-span-2 lg:col-span-3"><dt class="text-xs text-slate-500">Alamat</dt><dd class="font-semibold">{{ $student->alamat ?: '-' }}</dd></div>
        <div class="field-box"><dt class="text-xs text-slate-500">Nama ayah</dt><dd class="font-semibold">{{ $student->nama_ayah ?: '-' }}</dd></div>
        <div class="field-box"><dt class="text-xs text-slate-500">Nama ibu</dt><dd class="font-semibold">{{ $student->nama_ibu ?: '-' }}</dd></div>
        <div class="field-box"><dt class="text-xs text-slate-500">Nama wali</dt><dd class="font-semibold">{{ $student->nama_wali ?: '-' }}</dd></div>
        <div class="field-box"><dt class="text-xs text-slate-500">Asal sekolah</dt><dd class="font-semibold">{{ $student->asal_sekolah ?: '-' }}</dd></div>
        <div class="field-box"><dt class="text-xs text-slate-500">Tanggal masuk</dt><dd class="font-semibold">{{ $student->tanggal_masuk?->format('d-m-Y') ?? '-' }}</dd></div>
        <div class="field-box"><dt class="text-xs text-slate-500">Status</dt><dd class="font-semibold">{{ $student->statusLabel() }}@if ($student->tanggal_status) ({{ $student->tanggal_status->format('d-m-Y') }})@endif</dd></div>
        @if ($student->catatan)
            <div class="field-box sm:col-span-2 lg:col-span-3"><dt class="text-xs text-slate-500">Catatan</dt><dd class="font-semibold">{{ $student->catatan }}</dd></div>
        @endif
    </dl>
</div>

<div class="card overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4">
        <h2 class="flex items-center gap-2 font-semibold text-slate-900"><x-icon name="book" class="h-5 w-5 text-indigo-600" /> Nilai semester 1 sampai 6</h2>
        <span class="text-xs text-slate-500">Nilai hanya dicatat dari rapor, tidak dihitung oleh aplikasi.</span>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Mata pelajaran</th>
                    @for ($i = 1; $i <= 6; $i++)
                        <th class="th text-center">
                            Semester {{ $i }}
                            <span class="mt-0.5 block text-[11px] font-normal normal-case text-slate-500">
                                @if (isset($semMap[$i])){{ $semMap[$i]->kelas }} &middot; {{ $semMap[$i]->tahun_ajaran }}@else belum diisi @endif
                            </span>
                            @if ($kelola)
                                <a href="{{ route('students.grades.edit', [$student, $i]) }}" class="btn btn-secondary btn-sm mt-1 normal-case"><x-icon name="pencil" class="h-3.5 w-3.5" /> {{ isset($semMap[$i]) ? 'Ubah' : 'Isi' }}</a>
                            @endif
                        </th>
                    @endfor
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($subjects as $sub)
                    <tr class="hover:bg-slate-50">
                        <td class="td font-medium text-slate-800">{{ $sub->nama }} @if (! $sub->aktif)<span class="badge ml-1 bg-slate-100 text-slate-500">nonaktif</span>@endif</td>
                        @for ($i = 1; $i <= 6; $i++)
                            <td class="td text-center">
                                @if (isset($matrix[$sub->id][$i]))
                                    <span class="font-semibold text-slate-900">{{ rtrim(rtrim(number_format($matrix[$sub->id][$i], 2, ',', ''), '0'), ',') }}</span>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        @endfor
                    </tr>
                @empty
                    <tr><td colspan="7"><x-empty icon="book" text="Belum ada mata pelajaran. Tambahkan lewat menu Mata Pelajaran." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
