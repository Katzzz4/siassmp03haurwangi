@extends('layouts.app')
@section('title', $archive->judul)

@section('content')
<div class="card mb-6 p-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-start gap-4">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600"><x-icon name="folder" class="h-7 w-7" /></span>
            <div>
                <p class="font-mono text-xs text-slate-500">{{ $archive->nomor_agenda }}</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $archive->judul }}</h1>
                <div class="mt-2 flex flex-wrap gap-2">
                    <span class="badge bg-slate-100 text-slate-700">{{ $archive->kategoriLabel() }}</span>
                    @if ($archive->is_penting)
                        <span class="badge bg-amber-100 text-amber-800">Penting</span>
                    @endif
                    @if ($archive->disposisi_at)
                        <span class="badge bg-emerald-100 text-emerald-800">Sudah didisposisi</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('archives.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
            @if (auth()->user()->canManageData())
                <a href="{{ route('archives.edit', $archive) }}" class="btn btn-secondary"><x-icon name="pencil" class="h-4 w-4" /> Ubah</a>
            @endif
            @if (auth()->user()->hasRole('operator'))
                <form method="POST" action="{{ route('archives.destroy', $archive) }}" data-confirm data-confirm-title="Hapus arsip?" data-confirm-message="Arsip beserta berkas yang diunggah akan dihapus permanen." data-confirm-name="{{ $archive->judul }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger"><x-icon name="trash" class="h-4 w-4" /> Hapus</button>
                </form>
            @endif
        </div>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="card p-6">
            <h2 class="mb-4 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="file" class="h-5 w-5 text-indigo-600" /> Informasi dokumen</h2>
            <dl class="grid gap-3 text-sm sm:grid-cols-2">
                <div class="field-box"><dt class="text-xs text-slate-500">Tanggal dokumen</dt><dd class="font-semibold">{{ $archive->tanggal_dokumen->format('d-m-Y') }}</dd></div>
                <div class="field-box"><dt class="text-xs text-slate-500">Dicatat oleh</dt><dd class="font-semibold">{{ $archive->creator?->name ?? '-' }}</dd></div>
                <div class="field-box"><dt class="text-xs text-slate-500">Tahun ajaran</dt><dd class="font-semibold">{{ $archive->tahun_ajaran ?: '-' }}</dd></div>
                <div class="field-box"><dt class="text-xs text-slate-500">Kelas</dt><dd class="font-semibold">{{ $archive->kelas ?: '-' }}</dd></div>
                <div class="field-box sm:col-span-2"><dt class="text-xs text-slate-500">Keterangan</dt><dd class="font-semibold">{{ $archive->keterangan ?: '-' }}</dd></div>
            </dl>
        </div>

        @if ($archive->is_penting)
            <div class="card p-6">
                <h2 class="mb-4 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="shield" class="h-5 w-5 text-amber-600" /> Disposisi Kepala Sekolah</h2>
                @if ($archive->disposisi_at)
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
                        <p>{{ $archive->disposisi_catatan }}</p>
                        <p class="mt-2 text-xs text-emerald-700">oleh {{ $archive->disposer?->name ?? '-' }} &middot; {{ $archive->disposisi_at->format('d-m-Y H:i') }}</p>
                    </div>
                @else
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Belum ada disposisi untuk dokumen ini.</div>
                @endif

                @if (auth()->user()->hasRole('kepsek'))
                    <form method="POST" action="{{ route('archives.disposisi', $archive) }}" class="mt-5 space-y-3">
                        @csrf
                        <label class="label" for="disposisi_catatan">{{ $archive->disposisi_at ? 'Perbarui disposisi' : 'Tulis disposisi' }}</label>
                        <textarea id="disposisi_catatan" name="disposisi_catatan" rows="3" required maxlength="1000" class="input">{{ old('disposisi_catatan', $archive->disposisi_catatan) }}</textarea>
                        <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan disposisi</button>
                    </form>
                @endif
            </div>
        @endif
    </div>

    <div>
        <div class="card p-6">
            <h2 class="mb-4 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="download" class="h-5 w-5 text-indigo-600" /> Berkas</h2>
            @if ($archive->file_path)
                <div class="rounded-xl bg-slate-50 p-4 ring-1 ring-slate-100">
                    <p class="break-all text-sm font-semibold text-slate-800">{{ $archive->file_name }}</p>
                    <p class="text-xs text-slate-500">{{ $archive->fileSizeLabel() }}</p>
                </div>
                <a href="{{ route('archives.download', $archive) }}" class="btn btn-primary mt-4 w-full"><x-icon name="download" class="h-4 w-4" /> Unduh berkas</a>
            @else
                <x-empty icon="file" text="Dokumen ini tidak memiliki berkas." />
            @endif
        </div>
    </div>
</div>
@endsection
