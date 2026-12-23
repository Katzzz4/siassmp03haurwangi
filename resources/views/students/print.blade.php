<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buku Induk {{ $student->nama_lengkap }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page { size: A4; margin: 15mm; }
        body { font-family: 'Times New Roman', serif; color: #000; }
        @media print { .no-print { display: none !important; } }
        /* Jangan pakai class "grid": bentrok dengan utilitas Tailwind (display:grid) dan merusak tabel. */
        table.tbl { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.tbl td, table.tbl th { border: 1px solid #000; padding: 4px 6px; font-size: 12px; line-height: 1.35; vertical-align: middle; word-wrap: break-word; }
        table.tbl th { background: #eee; font-weight: 700; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        table.tbl thead th.sub { font-size: 10px; font-weight: 400; line-height: 1.25; }
        table.tbl tbody tr, .sign, .sign * { break-inside: avoid; page-break-inside: avoid; }
        table.tbl thead { display: table-header-group; }
        table.bio td:first-child { width: 32%; }
        table.nilai td:not(:first-child) { text-align: center; }
    </style>
</head>
<body class="bg-white p-6">
<div class="no-print mb-4 flex gap-2">
    <button onclick="window.print()" class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Cetak</button>
    <a href="{{ route('students.show', $student) }}" class="rounded border border-slate-300 px-4 py-2 text-sm">Kembali</a>
</div>

<div class="mx-auto max-w-[190mm]">
    <div class="border-b-4 border-double border-black pb-2 text-center">
        <p class="text-sm font-bold uppercase">Pemerintah Kabupaten Cianjur</p>
        <p class="text-lg font-bold uppercase">SMP Negeri 3 Haurwangi</p>
        <p class="text-xs">Jalan Buniayu, Desa Kertamukti, Kecamatan Haurwangi, Kabupaten Cianjur, Jawa Barat</p>
    </div>

    <h1 class="mt-3 text-center text-base font-bold uppercase underline">Buku Induk Peserta Didik</h1>

    <p class="mb-1 mt-4 text-sm font-bold">A. Biodata</p>
    <table class="tbl bio">
        <tr><td>Nomor Induk Siswa (NIS)</td><td>{{ $student->nis }}</td></tr>
        <tr><td>NISN</td><td>{{ $student->nisn ?: '-' }}</td></tr>
        <tr><td>Nama lengkap</td><td class="font-bold">{{ $student->nama_lengkap }}</td></tr>
        <tr><td>Jenis kelamin</td><td>{{ $student->jkLabel() }}</td></tr>
        <tr><td>Tempat, tanggal lahir</td><td>{{ $student->tempat_lahir }}, {{ $student->tanggal_lahir->format('d-m-Y') }}</td></tr>
        <tr><td>Agama</td><td>{{ $student->agama ?: '-' }}</td></tr>
        <tr><td>Alamat</td><td>{{ $student->alamat ?: '-' }}</td></tr>
        <tr><td>Nama ayah</td><td>{{ $student->nama_ayah ?: '-' }}</td></tr>
        <tr><td>Nama ibu</td><td>{{ $student->nama_ibu ?: '-' }}</td></tr>
        <tr><td>Nama wali</td><td>{{ $student->nama_wali ?: '-' }}</td></tr>
        <tr><td>Asal sekolah</td><td>{{ $student->asal_sekolah ?: '-' }}</td></tr>
        <tr><td>Tahun / tanggal masuk</td><td>{{ $student->tahun_masuk }} / {{ $student->tanggal_masuk?->format('d-m-Y') ?? '-' }}</td></tr>
        <tr><td>Status</td><td>{{ $student->statusLabel() }}@if ($student->tanggal_status) ({{ $student->tanggal_status->format('d-m-Y') }})@endif</td></tr>
    </table>

    <p class="mb-1 mt-4 text-sm font-bold">B. Nilai Semester 1 sampai 6</p>
    <table class="tbl nilai">
        <colgroup>
            <col style="width: 40%">
            @for ($i = 1; $i <= 6; $i++)<col style="width: 10%">@endfor
        </colgroup>
        <thead>
            <tr>
                <th rowspan="2" style="text-align:left">Mata pelajaran</th>
                @for ($i = 1; $i <= 6; $i++)
                    <th>Sem {{ $i }}</th>
                @endfor
            </tr>
            <tr>
                @for ($i = 1; $i <= 6; $i++)
                    <th class="sub">@if (isset($semMap[$i])){{ $semMap[$i]->kelas }}<br>{{ $semMap[$i]->tahun_ajaran }}@else - @endif</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @foreach ($subjects as $sub)
                <tr>
                    <td class="text-left">{{ $sub->nama }}</td>
                    @for ($i = 1; $i <= 6; $i++)
                        <td>@if (isset($matrix[$sub->id][$i])){{ rtrim(rtrim(number_format($matrix[$sub->id][$i], 2, ',', ''), '0'), ',') }}@else - @endif</td>
                    @endfor
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="sign mt-8 flex justify-end text-sm">
        <div class="w-64 text-center">
            <p>Cianjur, ........................ 20....</p>
            <p>Kepala Sekolah,</p>
            <div class="h-20"></div>
            <p>(................................................)</p>
            <p class="text-xs">NIP. ..............................</p>
        </div>
    </div>

    <p class="mt-6 text-[10px] text-gray-500">Dicetak oleh {{ auth()->user()->name }} pada {{ now()->format('d-m-Y H:i') }}. Dokumen ini memuat data pribadi; simpan dan musnahkan sesuai ketentuan sekolah.</p>
</div>
</body>
</html>
