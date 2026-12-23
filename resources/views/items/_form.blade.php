@php($it = $item ?? null)
<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="label" for="nama">Nama barang</label>
        <input id="nama" name="nama" type="text" required maxlength="255" value="{{ old('nama', $it?->nama) }}" class="input">
    </div>
    <div>
        <label class="label" for="kategori">Kategori</label>
        <select id="kategori" name="kategori" required class="input">
            @foreach (\App\Models\Item::KATEGORI as $kat)
                <option value="{{ $kat }}" @selected(old('kategori', $it?->kategori) === $kat)>{{ $kat }}</option>
            @endforeach
        </select>
    </div>
    @include('items._jenis_pinjam', ['jenis' => $it?->jenis, 'pinjam' => $it?->boleh_dipinjam ?? true])
    @if ($it === null)
        <div>
            <label class="label" for="jumlah">Jumlah awal (stok)</label>
            <input id="jumlah" name="jumlah" type="number" min="0" max="100000" required value="{{ old('jumlah', 1) }}" class="input">
        </div>
    @else
        <div>
            <p class="label">Stok saat ini</p>
            <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm"><span class="font-bold">{{ $it->jumlah }}</span> <span class="text-xs text-slate-500">(ubah lewat Mutasi Barang pada halaman detail)</span></div>
        </div>
    @endif
    <div>
        <label class="label" for="stok_minimum">Stok minimum</label>
        <input id="stok_minimum" name="stok_minimum" type="number" min="0" max="100000" value="{{ old('stok_minimum', $it?->stok_minimum ?? 0) }}" class="input">
        <p class="hint">Isi 0 jika tidak perlu peringatan stok menipis.</p>
    </div>
    <div>
        <label class="label" for="kondisi">Kondisi</label>
        <select id="kondisi" name="kondisi" required class="input">
            @foreach (\App\Models\Item::KONDISI as $key => $label)
                <option value="{{ $key }}" @selected(old('kondisi', $it?->kondisi ?? 'baik') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="lokasi">Lokasi</label>
        <input id="lokasi" name="lokasi" type="text" required maxlength="255" value="{{ old('lokasi', $it?->lokasi) }}" class="input">
    </div>
    <div>
        <label class="label" for="tanggal_perolehan">Tanggal perolehan</label>
        <input id="tanggal_perolehan" name="tanggal_perolehan" type="date" value="{{ old('tanggal_perolehan', $it?->tanggal_perolehan?->format('Y-m-d')) }}" class="input">
    </div>
    <div class="md:col-span-2">
        <label class="label" for="sumber">Sumber</label>
        <input id="sumber" name="sumber" type="text" maxlength="255" value="{{ old('sumber', $it?->sumber) }}" class="input">
    </div>
    <div class="md:col-span-2">
        <label class="label" for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="3" maxlength="2000" class="input">{{ old('keterangan', $it?->keterangan) }}</textarea>
    </div>
</div>
