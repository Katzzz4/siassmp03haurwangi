@php
    $jenisTerpilih = old('jenis', $jenis ?? null);
    $pinjamTerpilih = (string) old('boleh_dipinjam', ($pinjam ?? true) ? '1' : '0');
@endphp
<div>
    <label class="label" for="jenis">Jenis</label>
    <select id="jenis" name="jenis" required class="input" data-selected="{{ $jenisTerpilih }}"></select>
    <p class="hint">Pilihan jenis menyesuaikan kategori.</p>
</div>
<div>
    <label class="label" for="boleh_dipinjam">Izin peminjaman</label>
    <select id="boleh_dipinjam" name="boleh_dipinjam" required class="input">
        <option value="1" @selected($pinjamTerpilih === '1')>Boleh dipinjamkan</option>
        <option value="0" @selected($pinjamTerpilih === '0')>Tidak boleh dipinjamkan</option>
    </select>
</div>
<script>
    (function () {
        var peta = @json(\App\Models\Item::JENIS);
        var kat = document.getElementById('kategori');
        var jen = document.getElementById('jenis');
        var pilih = jen.dataset.selected;
        function isi() {
            jen.innerHTML = '';
            (peta[kat.value] || []).forEach(function (j) {
                var o = document.createElement('option');
                o.value = j; o.textContent = j;
                if (j === pilih) { o.selected = true; }
                jen.appendChild(o);
            });
            pilih = null;
        }
        kat.addEventListener('change', function () { pilih = null; isi(); });
        isi();
    })();
</script>
