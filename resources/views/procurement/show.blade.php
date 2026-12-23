@extends('layouts.app')
@section('title', 'Pengajuan ' . $procurement->kode)

@section('content')
@php
    $u = auth()->user();
    $langkah = [['diajukan', 'Diajukan'], ['diverifikasi', 'Diverifikasi PKS'], ['disetujui', 'Disetujui'], ['diterima', 'Barang diterima']];
    $urutan = ['diajukan' => 0, 'diverifikasi' => 1, 'disetujui' => 2, 'diterima' => 3];
    $posisi = $urutan[$procurement->status] ?? -1;
@endphp

<div class="card mb-6 p-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-start gap-4">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-100 text-violet-600"><x-icon name="cart" class="h-7 w-7" /></span>
            <div>
                <p class="font-mono text-xs text-slate-500">{{ $procurement->kode }}</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $procurement->nama_barang }} <span class="text-slate-400">&times; {{ $procurement->jumlah }}</span></h1>
                <div class="mt-2"><span class="badge {{ $procurement->statusBadge() }}">{{ $procurement->statusLabel() }}</span></div>
            </div>
        </div>
        <a href="{{ route('procurement.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
    </div>

    @if ($procurement->status === 'ditolak')
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
            <x-icon name="x" class="mt-0.5 h-5 w-5 shrink-0" />
            <div>
                <p class="font-semibold">Pengajuan ditolak</p>
                <p>{{ $procurement->catatan_persetujuan ?: ($procurement->catatan_verifikasi ?: 'Tanpa catatan.') }}</p>
            </div>
        </div>
    @else
        <ol class="mt-6 grid gap-3 sm:grid-cols-4">
            @foreach ($langkah as $i => [$kunci, $label])
                <li class="flex items-center gap-3 rounded-xl p-3 ring-1 {{ $i <= $posisi ? 'bg-emerald-50 ring-emerald-200' : 'bg-slate-50 ring-slate-200' }}">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold {{ $i <= $posisi ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-500' }}">
                        @if ($i <= $posisi)
                            <x-icon name="check" class="h-4 w-4" />
                        @else
                            {{ $i + 1 }}
                        @endif
                    </span>
                    <span class="text-sm font-medium {{ $i <= $posisi ? 'text-emerald-900' : 'text-slate-500' }}">{{ $label }}</span>
                </li>
            @endforeach
        </ol>
    @endif
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="card p-6 lg:col-span-2">
        <h2 class="mb-4 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="file" class="h-5 w-5 text-violet-600" /> Rincian pengajuan</h2>
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div class="field-box"><dt class="text-xs text-slate-500">Pengaju</dt><dd class="font-semibold">{{ $procurement->pengaju }}</dd></div>
            <div class="field-box"><dt class="text-xs text-slate-500">Dicatat oleh</dt><dd class="font-semibold">{{ $procurement->pencatat?->name ?? '-' }} ({{ $procurement->created_at->format('d-m-Y') }})</dd></div>
            <div class="field-box sm:col-span-2"><dt class="text-xs text-slate-500">Alasan</dt><dd class="font-semibold">{{ $procurement->alasan }}</dd></div>
            <div class="field-box sm:col-span-2">
                <dt class="text-xs text-slate-500">Bukti penguat</dt>
                <dd class="font-semibold">
                    @if ($procurement->bukti_link)
                        <a href="{{ $procurement->bukti_link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-indigo-600 hover:text-indigo-700"><x-icon name="eye" class="h-4 w-4" /> Buka bukti</a>
                        <span class="mt-0.5 block break-all text-xs font-normal text-slate-500">{{ $procurement->bukti_link }}</span>
                    @else
                        <span class="text-slate-500">Belum dilampirkan (pengajuan lama)</span>
                    @endif
                </dd>
            </div>
            <div class="field-box">
                <dt class="text-xs text-slate-500">Verifikasi PKS Bidang Pengelolaan</dt>
                <dd class="font-semibold">
                    @if ($procurement->diverifikasi_at)
                        {{ $procurement->verifikator?->name ?? '-' }} <span class="font-normal text-slate-500">({{ $procurement->diverifikasi_at->format('d-m-Y') }})</span>
                        <span class="block text-sm font-normal text-slate-600">{{ $procurement->catatan_verifikasi ?: '-' }}</span>
                    @else
                        <span class="font-normal text-slate-500">Belum diverifikasi</span>
                    @endif
                </dd>
            </div>
            <div class="field-box">
                <dt class="text-xs text-slate-500">Persetujuan Kepala Sekolah</dt>
                <dd class="font-semibold">
                    @if ($procurement->disetujui_at)
                        {{ $procurement->penyetuju?->name ?? '-' }} <span class="font-normal text-slate-500">({{ $procurement->disetujui_at->format('d-m-Y') }})</span>
                        <span class="block text-sm font-normal text-slate-600">{{ $procurement->catatan_persetujuan ?: '-' }}</span>
                    @else
                        <span class="font-normal text-slate-500">Belum diputuskan</span>
                    @endif
                </dd>
            </div>
            @if ($procurement->item)
                <div class="field-box sm:col-span-2">
                    <dt class="text-xs text-slate-500">Dicatat sebagai barang inventaris</dt>
                    <dd class="mt-1"><a href="{{ route('items.show', $procurement->item) }}" class="btn btn-secondary btn-sm"><x-icon name="box" class="h-4 w-4" /> {{ $procurement->item->kode }}: {{ $procurement->item->nama }}</a></dd>
                </div>
            @endif
        </dl>
    </div>

    <div class="space-y-6">
        @if ($u->hasRole('pks') && $procurement->status === 'diajukan')
            <div class="card p-6">
                <h2 class="mb-3 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="shield" class="h-5 w-5 text-indigo-600" /> Verifikasi pengajuan</h2>
                <form method="POST" action="{{ route('procurement.verifikasi', $procurement) }}" class="space-y-3">
                    @csrf
                    <textarea name="catatan" rows="3" maxlength="1000" placeholder="Catatan (wajib jika ditolak)" class="input">{{ old('catatan') }}</textarea>
                    <button type="submit" name="keputusan" value="setuju" class="btn btn-success w-full"><x-icon name="check" class="h-4 w-4" /> Verifikasi dan teruskan</button>
                    <button type="submit" name="keputusan" value="tolak" class="btn btn-outline-danger w-full"><x-icon name="x" class="h-4 w-4" /> Tolak</button>
                </form>
            </div>
        @endif

        @if ($u->hasRole('kepsek') && $procurement->status === 'diverifikasi')
            <div class="card p-6">
                <h2 class="mb-3 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="shield" class="h-5 w-5 text-indigo-600" /> Persetujuan pengajuan</h2>
                <form method="POST" action="{{ route('procurement.persetujuan', $procurement) }}" class="space-y-3">
                    @csrf
                    <textarea name="catatan" rows="3" maxlength="1000" placeholder="Catatan (wajib jika ditolak)" class="input">{{ old('catatan') }}</textarea>
                    <button type="submit" name="keputusan" value="setuju" class="btn btn-success w-full"><x-icon name="check" class="h-4 w-4" /> Setujui</button>
                    <button type="submit" name="keputusan" value="tolak" class="btn btn-outline-danger w-full"><x-icon name="x" class="h-4 w-4" /> Tolak</button>
                </form>
            </div>
        @endif

        @if ($u->canManageData() && in_array($procurement->status, ['diajukan', 'ditolak'], true))
            <div class="card p-6">
                <h2 class="mb-3 font-semibold text-slate-900">Tindakan</h2>
                <a href="{{ route('procurement.edit', $procurement) }}" class="btn btn-primary w-full">
                    <x-icon name="pencil" class="h-4 w-4" /> {{ $procurement->status === 'ditolak' ? 'Perbaiki dan ajukan ulang' : 'Ubah pengajuan' }}
                </a>
            </div>
        @endif

        @if ($u->canManageData() && $procurement->status === 'disetujui')
            <div class="card p-6">
                <h2 class="mb-1 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="box" class="h-5 w-5 text-emerald-600" /> Barang diterima</h2>
                <p class="mb-4 text-sm text-slate-500">Setelah barang diterima dan diperiksa, catat sebagai barang inventaris.</p>
                <form method="POST" action="{{ route('procurement.terima', $procurement) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="label" for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" required class="input">
                            @foreach (\App\Models\Item::KATEGORI as $kat)
                                <option value="{{ $kat }}" @selected(old('kategori') === $kat)>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    @include('items._jenis_pinjam')
                    <div>
                        <label class="label" for="kondisi">Kondisi</label>
                        <select id="kondisi" name="kondisi" required class="input">
                            @foreach (\App\Models\Item::KONDISI as $key => $label)
                                <option value="{{ $key }}" @selected(old('kondisi', 'baik') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label" for="lokasi">Lokasi penyimpanan</label>
                        <input id="lokasi" name="lokasi" type="text" required maxlength="255" value="{{ old('lokasi') }}" class="input">
                    </div>
                    <div>
                        <label class="label" for="tanggal_perolehan">Tanggal diterima</label>
                        <input id="tanggal_perolehan" name="tanggal_perolehan" type="date" required max="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal_perolehan', now()->format('Y-m-d')) }}" class="input">
                    </div>
                    <button type="submit" class="btn btn-success w-full"><x-icon name="check" class="h-4 w-4" /> Catat ke inventaris</button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
