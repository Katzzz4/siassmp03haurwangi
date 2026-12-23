@php($s = $student ?? null)
<div class="grid gap-x-4 gap-y-2.5 md:grid-cols-2 [&_.hint]:mt-0.5 [&_.hint]:text-[11px] [&_.input]:py-1.5 [&_.input]:text-[13px] [&_.label]:mb-0.5 [&_.label]:text-xs">
    <div class="md:col-span-2"><h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Identitas</h3></div>
    <div>
        <label class="label" for="nis">NIS</label>
        <input id="nis" name="nis" type="text" required maxlength="9" inputmode="numeric" autocomplete="off" placeholder="171807011" value="{{ old('nis', $s?->nis) }}" class="input">
        <p id="nisInfo" class="hint">Format: tahun ajaran (4 digit), kelas masuk (07-09), nomor urut (3 digit). Contoh 171807011.</p>
        <details class="mt-1">
            <summary class="cursor-pointer text-xs font-semibold text-indigo-600 hover:text-indigo-700">Buat NIS otomatis</summary>
            <div class="mt-2 flex flex-wrap items-end gap-2">
                <div>
                    <label class="label" for="nisTahun">Tahun ajaran</label>
                    <select id="nisTahun" class="input">
                        @php($taBerjalan = now()->month >= 7 ? now()->year : now()->year - 1)
                        @for ($y = now()->year + 1; $y >= 2010; $y--)
                            <option value="{{ $y }}" @selected($y === $taBerjalan)>{{ $y }}/{{ $y + 1 }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="label" for="nisKelas">Kelas masuk</label>
                    <select id="nisKelas" class="input">
                        @foreach (\App\Rules\NisSekolah::KELAS_MASUK as $kls)
                            <option value="{{ $kls }}">{{ $kls }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" id="nisBuat" class="btn btn-secondary">Buat</button>
            </div>
        </details>
    </div>
    <div>
        <label class="label" for="nisn">NISN</label>
        <input id="nisn" name="nisn" type="text" inputmode="numeric" maxlength="10" value="{{ old('nisn', $s?->nisn) }}" class="input">
        <p class="hint">10 digit, boleh dikosongkan.</p>
    </div>
    <div class="md:col-span-2">
        <label class="label" for="nama_lengkap">Nama lengkap</label>
        <input id="nama_lengkap" name="nama_lengkap" type="text" required maxlength="255" value="{{ old('nama_lengkap', $s?->nama_lengkap) }}" class="input">
    </div>
    <div>
        <label class="label" for="jenis_kelamin">Jenis kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" required class="input">
            @foreach (\App\Models\Student::JK as $key => $label)
                <option value="{{ $key }}" @selected(old('jenis_kelamin', $s?->jenis_kelamin) === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="agama">Agama</label>
        <select id="agama" name="agama" class="input">
            <option value="">-</option>
            @foreach (\App\Models\Student::AGAMA as $ag)
                <option value="{{ $ag }}" @selected(old('agama', $s?->agama) === $ag)>{{ $ag }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="tempat_lahir">Tempat lahir</label>
        <input id="tempat_lahir" name="tempat_lahir" type="text" required maxlength="100" value="{{ old('tempat_lahir', $s?->tempat_lahir) }}" class="input">
    </div>
    <div>
        <label class="label" for="tanggal_lahir">Tanggal lahir</label>
        <input id="tanggal_lahir" name="tanggal_lahir" type="date" required value="{{ old('tanggal_lahir', $s?->tanggal_lahir?->format('Y-m-d')) }}" class="input">
    </div>
    <div class="md:col-span-2">
        <label class="label" for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="2" maxlength="500" class="input">{{ old('alamat', $s?->alamat) }}</textarea>
    </div>

    <div class="mt-3 md:col-span-2"><h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Orang tua / wali</h3></div>
    <div>
        <label class="label" for="nama_ayah">Nama ayah</label>
        <input id="nama_ayah" name="nama_ayah" type="text" maxlength="255" value="{{ old('nama_ayah', $s?->nama_ayah) }}" class="input">
    </div>
    <div>
        <label class="label" for="nama_ibu">Nama ibu</label>
        <input id="nama_ibu" name="nama_ibu" type="text" maxlength="255" value="{{ old('nama_ibu', $s?->nama_ibu) }}" class="input">
    </div>
    <div class="md:col-span-2">
        <label class="label" for="nama_wali">Nama wali</label>
        <input id="nama_wali" name="nama_wali" type="text" maxlength="255" value="{{ old('nama_wali', $s?->nama_wali) }}" class="input">
    </div>

    <div class="mt-3 md:col-span-2"><h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Data sekolah</h3></div>
    <div>
        <label class="label" for="tahun_masuk">Tahun masuk (angkatan)</label>
        <input id="tahun_masuk" name="tahun_masuk" type="number" required min="2000" max="{{ now()->year + 1 }}" value="{{ old('tahun_masuk', $s?->tahun_masuk ?? now()->year) }}" class="input">
    </div>
    <div>
        <label class="label" for="tanggal_masuk">Tanggal masuk</label>
        <input id="tanggal_masuk" name="tanggal_masuk" type="date" value="{{ old('tanggal_masuk', $s?->tanggal_masuk?->format('Y-m-d')) }}" class="input">
    </div>
    <div class="md:col-span-2">
        <label class="label" for="asal_sekolah">Asal sekolah</label>
        <input id="asal_sekolah" name="asal_sekolah" type="text" maxlength="255" value="{{ old('asal_sekolah', $s?->asal_sekolah) }}" class="input">
    </div>
    <div>
        <label class="label" for="status">Status</label>
        <select id="status" name="status" required class="input">
            @foreach (\App\Models\Student::STATUS as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $s?->status ?? 'aktif') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="tanggal_status">Tanggal status</label>
        <input id="tanggal_status" name="tanggal_status" type="date" value="{{ old('tanggal_status', $s?->tanggal_status?->format('Y-m-d')) }}" class="input">
        <p class="hint">Mis. tanggal lulus atau pindah.</p>
    </div>
    <div class="md:col-span-2">
        <label class="label" for="catatan">Catatan</label>
        <textarea id="catatan" name="catatan" rows="2" maxlength="2000" class="input">{{ old('catatan', $s?->catatan) }}</textarea>
    </div>
</div>
<script>
    (function () {
        var el = document.getElementById('nis'), out = document.getElementById('nisInfo'), tm = document.getElementById('tahun_masuk');
        if (!el || !out) return;
        var awal = out.textContent, tmManual = false;
        if (tm) tm.addEventListener('input', function () { tmManual = true; });
        function ubah(teks, warna) { out.textContent = teks; out.className = 'hint ' + warna; }
        function cek(isiTahun) {
            var v = el.value.trim();
            if (!v) { ubah(awal, ''); return; }
            if (!/^\d+$/.test(v)) { ubah('NIS hanya boleh berisi angka.', 'text-amber-600'); return; }
            if (v.length < 9) { ubah('Baru ' + v.length + ' dari 9 digit.', 'text-amber-600'); return; }
            var a = +v.slice(0, 2), b = +v.slice(2, 4), kelas = v.slice(4, 6), urut = v.slice(6, 9);
            if (b !== (a + 1) % 100) { ubah('Empat digit pertama harus tahun ajaran berurutan, mis. 1718.', 'text-rose-600'); return; }
            if (['07', '08', '09'].indexOf(kelas) < 0) { ubah('Kelas masuk (digit ke-5 dan 6) harus 07, 08, atau 09.', 'text-rose-600'); return; }
            if (urut === '000') { ubah('Nomor urut harus 001 sampai 999.', 'text-rose-600'); return; }
            var teks = 'Tahun ajaran 20' + v.slice(0, 2) + '/20' + v.slice(2, 4) + ', masuk kelas ' + kelas + ', urutan ke-' + parseInt(urut, 10) + '.';
            if (isiTahun && tm && !tmManual) { tm.value = 2000 + a; teks += ' Tahun masuk diisi ' + (2000 + a) + '.'; }
            ubah(teks, 'text-emerald-600');
        }
        el.addEventListener('input', function () { cek(true); });
        if (el.value) cek(false);

        var btn = document.getElementById('nisBuat');
        if (btn) btn.addEventListener('click', function () {
            var url = @json(route('students.nis.next')) + '?tahun=' + encodeURIComponent(document.getElementById('nisTahun').value) + '&kelas=' + encodeURIComponent(document.getElementById('nisKelas').value);
            btn.disabled = true;
            fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
                .then(function (h) {
                    if (!h.ok) { ubah((h.j && h.j.message) || 'NIS otomatis belum bisa dibuat.', 'text-rose-600'); return; }
                    el.value = h.j.nis; el.dispatchEvent(new Event('input')); el.focus();
                })
                .catch(function () { ubah('Gagal menghubungi server. Coba lagi.', 'text-rose-600'); })
                .then(function () { btn.disabled = false; });
        });
    })();
</script>
