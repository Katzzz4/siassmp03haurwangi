@php($a = $archive ?? null)
<div class="grid gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="label" for="judul">Judul dokumen</label>
        <input id="judul" name="judul" type="text" required maxlength="255" value="{{ old('judul', $a?->judul) }}" class="input">
    </div>
    <div>
        <label class="label" for="kategori">Kategori</label>
        <select id="kategori" name="kategori" required class="input">
            @foreach (\App\Models\Archive::KATEGORI as $key => $label)
                <option value="{{ $key }}" @selected(old('kategori', $a?->kategori) === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="tanggal_dokumen">Tanggal dokumen</label>
        <input id="tanggal_dokumen" name="tanggal_dokumen" type="date" required value="{{ old('tanggal_dokumen', $a?->tanggal_dokumen?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="input">
    </div>
    <div>
        <label class="label" for="tahun_ajaran">Tahun ajaran</label>
        <input id="tahun_ajaran" name="tahun_ajaran" type="text" maxlength="15" placeholder="2025/2026" value="{{ old('tahun_ajaran', $a?->tahun_ajaran) }}" class="input">
        <p class="hint">Isi untuk rekap nilai.</p>
    </div>
    <div>
        <label class="label" for="kelas">Kelas</label>
        <input id="kelas" name="kelas" type="text" maxlength="20" placeholder="VII-A" value="{{ old('kelas', $a?->kelas) }}" class="input">
        <p class="hint">Isi untuk rekap nilai.</p>
    </div>
    <div class="md:col-span-2">
        <label class="label" for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="2" maxlength="2000" class="input">{{ old('keterangan', $a?->keterangan) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="label" for="berkas">Berkas</label>
        <div class="rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-4 text-center">
            <x-icon name="upload" class="mx-auto h-7 w-7 text-slate-400" />
            <p class="mt-1.5 text-sm text-slate-600">PDF, gambar, Word, atau Excel (maksimal 10 MB)</p>
            <input id="berkas" name="berkas" type="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" class="mx-auto mt-2.5 block w-full max-w-xs text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-1.5 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-700">
            @if ($a?->file_name)
                <p class="hint">Berkas saat ini: {{ $a->file_name }}. Pilih berkas baru hanya jika ingin menggantinya.</p>
            @endif
        </div>
    </div>
    <div class="md:col-span-2">
        <label class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <input type="checkbox" name="is_penting" value="1" class="mt-0.5 rounded border-amber-300" @checked(old('is_penting', $a?->is_penting))>
            <span><span class="font-semibold">Tandai sebagai dokumen penting.</span> Dokumen penting perlu disposisi dari Kepala Sekolah.</span>
        </label>
    </div>
</div>
