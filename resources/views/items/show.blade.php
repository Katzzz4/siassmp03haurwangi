@extends('layouts.app')
@section('title', $item->nama)

@section('content')
<div class="card mb-6 p-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-start gap-4">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-100 text-sky-600"><x-icon name="box" class="h-7 w-7" /></span>
            <div>
                <p class="font-mono text-xs text-slate-500">{{ $item->kode }}</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $item->nama }}</h1>
                <div class="mt-2 flex flex-wrap gap-2">
                    <span class="badge bg-slate-100 text-slate-700">{{ $item->kategori }}</span>
                    @if ($item->jenis)
                        <span class="badge bg-slate-100 text-slate-700">{{ $item->jenis }}</span>
                    @endif
                    <span class="badge {{ $item->izinPinjamBadge() }}">{{ $item->izinPinjamLabel() }}</span>
                    <span class="badge {{ $item->kondisiBadge() }}">{{ $item->kondisiLabel() }}</span>
                    @if ($item->stokMenipis())
                        <span class="badge bg-rose-100 text-rose-800">Stok menipis</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('items.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
            @if (auth()->user()->canManageData())
                @if ($item->boleh_dipinjam)
                    <a href="{{ route('loans.create', ['item' => $item->id]) }}" class="btn btn-secondary"><x-icon name="loan" class="h-4 w-4" /> Pinjamkan</a>
                @endif
                <a href="{{ route('items.edit', $item) }}" class="btn btn-secondary"><x-icon name="pencil" class="h-4 w-4" /> Ubah</a>
            @endif
            @if (auth()->user()->hasRole('operator'))
                <form method="POST" action="{{ route('items.destroy', $item) }}" data-confirm data-confirm-title="Hapus barang?" data-confirm-message="Seluruh riwayat mutasi dan pemeriksaan barang ini juga akan ikut terhapus." data-confirm-name="{{ $item->nama }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger"><x-icon name="trash" class="h-4 w-4" /> Hapus</button>
                </form>
            @endif
        </div>
    </div>

    <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-4">
        <div class="field-box"><dt class="text-xs text-slate-500">Stok saat ini</dt><dd class="text-2xl font-extrabold text-slate-900">{{ $item->jumlah }}</dd><dd class="text-xs text-slate-500">Minimum: {{ $item->stok_minimum }}</dd>@if ($item->jumlahDipinjam() > 0)<dd class="text-xs font-semibold text-blue-700">{{ $item->jumlahDipinjam() }} dipinjam, {{ $item->tersedia() }} tersedia</dd>@endif</div>
        <div class="field-box"><dt class="text-xs text-slate-500">Lokasi</dt><dd class="font-semibold">{{ $item->lokasi }}</dd></div>
        <div class="field-box"><dt class="text-xs text-slate-500">Tanggal perolehan</dt><dd class="font-semibold">{{ $item->tanggal_perolehan?->format('d-m-Y') ?? '-' }}</dd></div>
        <div class="field-box"><dt class="text-xs text-slate-500">Sumber</dt><dd class="font-semibold">{{ $item->sumber ?: '-' }}</dd></div>
        @if ($item->keterangan)
            <div class="field-box sm:col-span-2 lg:col-span-4"><dt class="text-xs text-slate-500">Keterangan</dt><dd class="font-semibold">{{ $item->keterangan }}</dd></div>
        @endif
    </dl>
</div>

@if (auth()->user()->canManageData())
    <div class="mb-6 grid gap-6 lg:grid-cols-2">
        <div class="card p-6">
            <h2 class="mb-4 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="swap" class="h-5 w-5 text-emerald-600" /> Catat mutasi barang</h2>
            <form method="POST" action="{{ route('movements.store', $item) }}" class="grid gap-4 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="label" for="kategori_mutasi">Jenis mutasi</label>
                    <select id="kategori_mutasi" name="kategori" required class="input">
                        <optgroup label="Barang masuk">
                            @foreach (\App\Models\StockMovement::MASUK_MANUAL as $key => $label)
                                <option value="{{ $key }}" @selected(old('kategori') === $key)>{{ $label }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Barang keluar">
                            @foreach (\App\Models\StockMovement::KELUAR_MANUAL as $key => $label)
                                <option value="{{ $key }}" @selected(old('kategori') === $key)>{{ $label }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>
                <div>
                    <label class="label" for="jumlah_mutasi">Jumlah</label>
                    <input id="jumlah_mutasi" name="jumlah" type="number" min="1" max="100000" required value="{{ old('jumlah', 1) }}" class="input">
                </div>
                <div>
                    <label class="label" for="tanggal_mutasi">Tanggal</label>
                    <input id="tanggal_mutasi" name="tanggal" type="date" required max="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal', now()->format('Y-m-d')) }}" class="input">
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="pihak">Pihak terkait</label>
                    <input id="pihak" name="pihak" type="text" maxlength="255" placeholder="Pemberi / tujuan" value="{{ old('pihak') }}" class="input">
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="keterangan_mutasi">Keterangan</label>
                    <input id="keterangan_mutasi" name="keterangan" type="text" maxlength="1000" value="{{ old('keterangan') }}" class="input">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="btn btn-success"><x-icon name="check" class="h-4 w-4" /> Simpan mutasi</button>
                </div>
            </form>
        </div>

        <div class="card p-6">
            <h2 class="mb-4 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="check-circle" class="h-5 w-5 text-violet-600" /> Catat pemeriksaan berkala</h2>
            <form method="POST" action="{{ route('items.checks.store', $item) }}" class="grid gap-4 sm:grid-cols-2">
                @csrf
                <div>
                    <label class="label" for="tanggal_periksa">Tanggal</label>
                    <input id="tanggal_periksa" name="tanggal_periksa" type="date" required max="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal_periksa', now()->format('Y-m-d')) }}" class="input">
                </div>
                <div>
                    <label class="label" for="jumlah_fisik">Jumlah fisik ditemukan</label>
                    <input id="jumlah_fisik" name="jumlah_fisik" type="number" min="0" required value="{{ old('jumlah_fisik', $item->jumlah) }}" class="input">
                    @if ($item->jumlahDipinjam() > 0)
                        <p class="hint">Hitung juga {{ $item->jumlahDipinjam() }} unit yang sedang dipinjam sebagai jumlah fisik.</p>
                    @endif
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="kondisi_periksa">Kondisi saat diperiksa</label>
                    <select id="kondisi_periksa" name="kondisi" required class="input">
                        @foreach (\App\Models\Item::KONDISI as $key => $label)
                            <option value="{{ $key }}" @selected(old('kondisi', $item->kondisi) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2 text-sm text-slate-700 sm:col-span-2">
                    <label class="flex items-center gap-2"><input type="checkbox" name="lokasi_sesuai" value="1" class="rounded border-slate-300" checked> Lokasi sesuai catatan</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="perbarui_data" value="1" class="rounded border-slate-300"> Perbarui data barang sesuai hasil (stok dikoreksi)</label>
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="catatan">Catatan</label>
                    <input id="catatan" name="catatan" type="text" maxlength="1000" value="{{ old('catatan') }}" class="input">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan pemeriksaan</button>
                </div>
            </form>
        </div>
    </div>
@endif

<div class="grid gap-6 lg:grid-cols-2">
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 class="flex items-center gap-2 font-semibold text-slate-900"><x-icon name="swap" class="h-5 w-5 text-emerald-600" /> Riwayat mutasi terbaru</h2>
            <a href="{{ route('movements.index', ['item' => $item->id]) }}" class="btn btn-secondary btn-sm">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50"><tr><th class="th">Tanggal</th><th class="th">Jenis</th><th class="th">Jumlah</th><th class="th">Stok</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($movements as $m)
                        <tr>
                            <td class="td whitespace-nowrap">{{ $m->tanggal->format('d-m-Y') }}</td>
                            <td class="td"><span class="badge {{ $m->tipeBadge() }}">{{ \App\Models\StockMovement::TIPE[$m->tipe] ?? $m->tipe }}</span> <span class="ml-1 text-xs text-slate-500">{{ \App\Models\StockMovement::kategoriLabel($m->kategori) }}</span></td>
                            <td class="td font-semibold">{{ $m->jumlah }}</td>
                            <td class="td whitespace-nowrap">{{ $m->stok_sebelum }} &rarr; {{ $m->stok_sesudah }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-empty icon="swap" text="Belum ada mutasi." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="flex items-center gap-2 font-semibold text-slate-900"><x-icon name="check-circle" class="h-5 w-5 text-violet-600" /> Riwayat pemeriksaan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50"><tr><th class="th">Tanggal</th><th class="th">Tercatat</th><th class="th">Fisik</th><th class="th">Hasil</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($item->checks as $c)
                        <tr>
                            <td class="td whitespace-nowrap">{{ $c->tanggal_periksa->format('d-m-Y') }}</td>
                            <td class="td">{{ $c->jumlah_tercatat }}</td>
                            <td class="td">{{ $c->jumlah_fisik }}</td>
                            <td class="td">
                                @if ($c->sesuai)
                                    <span class="badge bg-emerald-100 text-emerald-800">Sesuai</span>
                                @else
                                    <span class="badge bg-rose-100 text-rose-800">Tidak sesuai</span>
                                @endif
                                @if ($c->catatan)
                                    <span class="mt-1 block text-xs text-slate-500">{{ $c->catatan }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-empty icon="check-circle" text="Belum ada pemeriksaan." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mt-6 overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-3">
        <h3 class="text-base font-bold text-slate-900">Riwayat peminjaman</h3>
        <a href="{{ route('loans.index', ['item' => $item->id]) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Lihat semua</a>
    </div>
    @if ($loans->isEmpty())
        <p class="px-5 py-6 text-sm text-slate-500">Barang ini belum pernah dipinjam.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50"><tr><th class="th">Kode</th><th class="th">Peminjam</th><th class="th">Jumlah</th><th class="th">Pinjam</th><th class="th">Rencana kembali</th><th class="th">Status</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($loans as $l)
                        <tr class="cursor-pointer transition hover:bg-indigo-50/50" data-href="{{ route('loans.show', $l) }}">
                            <td class="td font-mono text-xs">{{ $l->kode }}</td>
                            <td class="td">{{ $l->peminjam }}</td>
                            <td class="td font-bold">{{ $l->jumlah }}</td>
                            <td class="td whitespace-nowrap">{{ $l->tanggal_pinjam->format('d-m-Y') }}</td>
                            <td class="td whitespace-nowrap">{{ $l->tanggal_rencana_kembali->format('d-m-Y') }}</td>
                            <td class="td"><span class="badge {{ $l->statusBadge() }}">{{ $l->statusLabel() }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
