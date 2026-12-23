@extends('layouts.app')
@section('title', 'Nilai Semester ' . $semester)

@section('content')
<x-page-header :title="'Nilai Semester ' . $semester" :subtitle="$student->nama_lengkap . ' (NIS ' . $student->nis . ')'">
    <a href="{{ route('students.show', $student) }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
</x-page-header>

<form method="POST" action="{{ route('students.grades.update', [$student, $semester]) }}" class="card p-6">
    @csrf
    @method('PUT')
    <div class="grid gap-5 md:grid-cols-3">
        <div>
            <label class="label" for="kelas">Kelas</label>
            <input id="kelas" name="kelas" type="text" required maxlength="20" placeholder="{{ $kelasBawaan }}" value="{{ old('kelas', $sem?->kelas) }}" class="input">
        </div>
        <div>
            <label class="label" for="tahun_ajaran">Tahun ajaran</label>
            <input id="tahun_ajaran" name="tahun_ajaran" type="text" required maxlength="9" placeholder="{{ $tahunBawaan }}" value="{{ old('tahun_ajaran', $sem?->tahun_ajaran ?? $tahunBawaan) }}" class="input">
        </div>
        <div>
            <label class="label" for="catatan">Catatan (opsional)</label>
            <input id="catatan" name="catatan" type="text" maxlength="1000" value="{{ old('catatan', $sem?->catatan) }}" class="input">
        </div>
    </div>

    <h2 class="mb-3 mt-6 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="book" class="h-5 w-5 text-indigo-600" /> Nilai akhir per mata pelajaran</h2>
    <p class="mb-4 text-sm text-slate-500">Salin nilai akhir dari rapor (0 sampai 100, boleh desimal). Kosongkan jika mata pelajaran tidak ada pada semester ini.</p>

    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($subjects as $sub)
            <div class="field-box">
                <label class="label" for="nilai_{{ $sub->id }}">{{ $sub->nama }} @if (! $sub->aktif)<span class="text-xs text-slate-400">(nonaktif)</span>@endif</label>
                <input id="nilai_{{ $sub->id }}" name="nilai[{{ $sub->id }}]" type="number" min="0" max="100" step="0.01" inputmode="decimal"
                       value="{{ old('nilai.' . $sub->id, isset($nilai[$sub->id]) ? $nilai[$sub->id] : '') }}" class="input">
            </div>
        @endforeach
    </div>

    <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-5">
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan nilai</button>
        <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
