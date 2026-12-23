@extends('layouts.app')
@section('title', 'Catat Peminjaman')

@section('content')
<div class="mx-auto max-w-4xl">
    <x-page-header title="Catat Peminjaman" subtitle="Stok barang tidak berubah, hanya jumlah yang tersedia berkurang sampai barang dikembalikan.">
        <a href="{{ route('loans.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
    </x-page-header>

    @if ($items->isEmpty())
        <div class="card p-6"><x-empty icon="box" text="Belum ada barang yang diizinkan untuk dipinjamkan. Atur izin peminjaman pada data barang terlebih dahulu." /></div>
    @else
        <form method="POST" action="{{ route('loans.store') }}" class="card p-5">
            @csrf
            <div class="grid gap-x-4 gap-y-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="label" for="item_id">Barang yang dipinjam</label>
                    <select id="item_id" name="item_id" required class="input">
                        <option value="">Pilih barang</option>
                        @foreach ($items as $i)
                            <option value="{{ $i->id }}" data-tersedia="{{ $i->tersedia() }}" @selected((int) old('item_id', $dipilih) === $i->id) @disabled($i->tersedia() < 1)>
                                {{ $i->nama }} ({{ $i->kode }}), tersedia {{ $i->tersedia() }} dari {{ $i->jumlah }}
                            </option>
                        @endforeach
                    </select>
                    <p class="hint">Hanya barang yang diizinkan untuk dipinjamkan yang tampil di sini.</p>
                </div>
                <div>
                    <label class="label" for="jumlah">Jumlah dipinjam</label>
                    <input id="jumlah" name="jumlah" type="number" min="1" required value="{{ old('jumlah', 1) }}" class="input">
                    <p id="hintTersedia" class="hint">Pilih barang untuk melihat jumlah yang tersedia.</p>
                </div>
                <div>
                    <label class="label" for="peminjam">Nama peminjam</label>
                    <input id="peminjam" name="peminjam" type="text" required maxlength="255" placeholder="Nama guru atau unit, mis. Guru IPA" value="{{ old('peminjam') }}" class="input">
                </div>
                <div class="md:col-span-2">
                    <label class="label" for="keperluan">Keperluan</label>
                    <input id="keperluan" name="keperluan" type="text" maxlength="255" placeholder="Mis. praktikum, presentasi, latihan ekstrakurikuler" value="{{ old('keperluan') }}" class="input">
                </div>
                <div>
                    <label class="label" for="tanggal_pinjam">Tanggal pinjam</label>
                    <input id="tanggal_pinjam" name="tanggal_pinjam" type="date" required max="{{ now()->toDateString() }}" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" class="input">
                </div>
                <div>
                    <label class="label" for="tanggal_rencana_kembali">Rencana tanggal kembali</label>
                    <input id="tanggal_rencana_kembali" name="tanggal_rencana_kembali" type="date" required value="{{ old('tanggal_rencana_kembali', now()->addDays(7)->toDateString()) }}" class="input">
                </div>
            </div>
            <div class="mt-5 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan peminjaman</button>
                <a href="{{ route('loans.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>

        <script>
            (function () {
                var sel = document.getElementById('item_id'), jml = document.getElementById('jumlah'), hint = document.getElementById('hintTersedia');
                var pinjam = document.getElementById('tanggal_pinjam'), kembali = document.getElementById('tanggal_rencana_kembali');
                function ubahItem() {
                    var o = sel.options[sel.selectedIndex];
                    if (!o || !o.value) { jml.removeAttribute('max'); hint.textContent = 'Pilih barang untuk melihat jumlah yang tersedia.'; return; }
                    var t = parseInt(o.getAttribute('data-tersedia'), 10) || 0;
                    jml.max = t; hint.textContent = 'Tersedia ' + t + ' unit.';
                }
                function ubahTanggal() { kembali.min = pinjam.value || ''; }
                sel.addEventListener('change', ubahItem); pinjam.addEventListener('change', ubahTanggal);
                ubahItem(); ubahTanggal();
            })();
        </script>
    @endif
</div>
@endsection
