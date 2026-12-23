@extends('layouts.app')
@section('title', 'Impor Buku Induk')

@section('content')
<x-page-header title="Impor Buku Induk dari CSV" subtitle="Memindahkan data dari Excel: simpan sebagai CSV (UTF-8), lalu unggah di sini.">
    <a href="{{ route('students.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
</x-page-header>

@if (session('import_result'))
    @php($hasil = session('import_result'))
    <div class="card mb-6 p-5">
        <h2 class="mb-3 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="check-circle" class="h-5 w-5 text-emerald-600" /> Hasil impor {{ session('import_jenis') === 'nilai' ? 'nilai' : 'biodata' }}</h2>
        <div class="mb-3 flex flex-wrap gap-2 text-sm">
            <span class="badge bg-emerald-100 text-emerald-800">Baru: {{ $hasil['dibuat'] }}</span>
            <span class="badge bg-sky-100 text-sky-800">Diperbarui: {{ $hasil['diperbarui'] }}</span>
            <span class="badge {{ $hasil['gagal'] > 0 ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-600' }}">Gagal: {{ $hasil['gagal'] }}</span>
        </div>
        @if ($hasil['info'])
            <p class="mb-3 text-sm text-slate-600">{{ $hasil['info'] }}</p>
        @endif
        @if (count($hasil['galat']) > 0)
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
                <p class="mb-1 font-semibold">Baris yang dilewati (maksimal 30 ditampilkan):</p>
                <ul class="list-disc pl-5">
                    @foreach ($hasil['galat'] as $g)
                        <li>{{ $g }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif

<div class="grid gap-6 lg:grid-cols-2">
    <div class="card p-6">
        <h2 class="mb-1 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="users" class="h-5 w-5 text-rose-600" /> 1. Biodata peserta didik</h2>
        <p class="mb-3 text-sm text-slate-500">Impor lebih dulu sebelum nilai. Baris dengan NIS yang sudah ada akan memperbarui datanya.</p>
        <p class="mb-3 text-xs text-slate-500">Kolom wajib: <span class="font-mono">nis, nama_lengkap, jenis_kelamin (L/P), tempat_lahir, tanggal_lahir, tahun_masuk</span>. Tanggal: YYYY-MM-DD atau DD-MM-YYYY.</p>
        <a href="{{ route('students.template.biodata') }}" class="btn btn-secondary btn-sm mb-4"><x-icon name="download" class="h-4 w-4" /> Unduh templat biodata</a>
        <form method="POST" action="{{ route('students.import.biodata') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <input type="file" name="berkas" accept=".csv,.txt" required class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-700">
            <button type="submit" class="btn btn-primary"><x-icon name="upload" class="h-4 w-4" /> Impor biodata</button>
        </form>
    </div>

    <div class="card p-6">
        <h2 class="mb-1 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="book" class="h-5 w-5 text-indigo-600" /> 2. Nilai semester</h2>
        <p class="mb-3 text-sm text-slate-500">Satu baris = satu peserta didik pada satu semester. Sel nilai yang kosong dilewati (tidak menghapus nilai lama).</p>
        <p class="mb-3 text-xs text-slate-500">Kolom: <span class="font-mono">nis, semester (1-6), kelas, tahun_ajaran</span>, lalu satu kolom per kode mata pelajaran:
            @foreach ($subjects as $sub)<span class="font-mono">{{ strtolower($sub->kode) }}</span>@if (! $loop->last), @endif @endforeach.
        </p>
        <a href="{{ route('students.template.nilai') }}" class="btn btn-secondary btn-sm mb-4"><x-icon name="download" class="h-4 w-4" /> Unduh templat nilai</a>
        <form method="POST" action="{{ route('students.import.nilai') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <input type="file" name="berkas" accept=".csv,.txt" required class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-700">
            <button type="submit" class="btn btn-primary"><x-icon name="upload" class="h-4 w-4" /> Impor nilai</button>
        </form>
    </div>
</div>

<div class="mt-6 rounded-xl border border-slate-200 bg-white p-4 text-sm text-slate-600">
    <p class="font-semibold text-slate-800">Tips Excel</p>
    <ul class="mt-1 list-disc pl-5">
        <li>Pilih Save As, lalu <span class="font-semibold">CSV UTF-8 (Comma delimited)</span>. Pemisah titik koma juga dikenali.</li>
        <li>Maksimal 2000 baris dan 2 MB per berkas. Impor data besar dalam beberapa berkas.</li>
        <li>Coba dulu dengan data dummy. Jangan mengunggah data asli tanpa izin tertulis dari sekolah.</li>
    </ul>
</div>
@endsection
