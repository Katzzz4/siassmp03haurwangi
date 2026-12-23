@php($p = $procurement ?? null)
<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label class="label" for="pengaju">Pengaju (guru atau unit)</label>
        <input id="pengaju" name="pengaju" type="text" required maxlength="255" value="{{ old('pengaju', $p?->pengaju) }}" class="input">
    </div>
    <div>
        <label class="label" for="nama_barang">Nama barang</label>
        <input id="nama_barang" name="nama_barang" type="text" required maxlength="255" value="{{ old('nama_barang', $p?->nama_barang) }}" class="input">
    </div>
    <div>
        <label class="label" for="jumlah">Jumlah</label>
        <input id="jumlah" name="jumlah" type="number" min="1" max="100000" required value="{{ old('jumlah', $p?->jumlah ?? 1) }}" class="input">
    </div>
    <div class="md:col-span-2">
        <label class="label" for="alasan">Alasan pengajuan</label>
        <textarea id="alasan" name="alasan" rows="3" required maxlength="2000" class="input">{{ old('alasan', $p?->alasan) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="label" for="bukti_link">Link bukti penguat</label>
        <input id="bukti_link" name="bukti_link" type="url" required maxlength="500" placeholder="https://drive.google.com/..." value="{{ old('bukti_link', $p?->bukti_link) }}" class="input">
        <p class="hint">Tempel link foto atau berkas bukti di Google Drive, misalnya foto surat atau pesan permintaan dari guru yang mengajukan barang ini. Atur akses berbagi agar dapat dibuka oleh pihak sekolah.</p>
    </div>
</div>
