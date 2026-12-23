<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAS | SMPN 03 Haurwangi</title>
    <meta name="description" content="Sistem Informasi Administrasi Sekolah SMPN 03 Haurwangi: arsip, inventaris, pengadaan barang, dan buku induk dalam satu tempat.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        }
    </script>
    <style>
        @keyframes sias-turun { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(5px); } }
        .sias-turun { animation: sias-turun 1.8s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) { .sias-turun { animation: none; } }
    </style>
</head>
<body class="bg-white font-sans text-slate-600 antialiased">

{{-- ===================== HEADER ===================== --}}
<header id="siteHeader" data-scrolled="false"
        class="sticky top-0 z-50 border-b border-transparent transition duration-300 data-[scrolled=true]:border-white/10 data-[scrolled=true]:bg-slate-950/85 data-[scrolled=true]:shadow-lg data-[scrolled=true]:shadow-slate-950/20 data-[scrolled=true]:backdrop-blur-xl">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-5 sm:px-6 md:grid md:grid-cols-[1fr_auto_1fr]">
        <a href="{{ url('/') }}" class="flex items-center gap-3 md:justify-self-start">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-400 to-violet-500 text-base font-extrabold text-white shadow-lg shadow-indigo-500/30 ring-1 ring-white/30">S</span>
            <span class="leading-tight">
                <span class="block text-sm font-extrabold tracking-wide text-white">SIAS</span>
                <span class="block text-[11px] font-medium text-slate-300">SMPN 03 Haurwangi</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 rounded-full border border-white/10 bg-white/5 p-1 text-sm font-semibold text-slate-300 md:flex">
            @foreach ([['#fitur', 'Fitur'], ['#alur', 'Alur Pengadaan'], ['#pengguna', 'Pengguna']] as [$href, $label])
                <a href="{{ $href }}" data-nav class="rounded-full px-4 py-1.5 transition hover:text-white data-[active=true]:bg-white/15 data-[active=true]:text-white data-[active=true]:ring-1 data-[active=true]:ring-white/20">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2 md:justify-self-end">
            <a href="{{ route('login') }}" class="inline-flex items-center rounded-full bg-white px-5 py-2 text-sm font-semibold text-indigo-700 shadow-md shadow-black/20 transition hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-950">Login</a>
            <button id="menuBtn" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mobileNav"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-white transition hover:bg-white/10 md:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
            </button>
        </div>
    </div>
    <div id="mobileNav" class="hidden border-t border-white/10 bg-slate-950/95 backdrop-blur-xl md:hidden">
        <nav class="mx-auto flex max-w-6xl flex-col gap-1 px-5 py-3 text-sm font-semibold text-slate-200 sm:px-6">
            @foreach ([['#fitur', 'Fitur'], ['#alur', 'Alur Pengadaan'], ['#pengguna', 'Pengguna']] as [$href, $label])
                <a href="{{ $href }}" class="rounded-xl px-3 py-2.5 transition hover:bg-white/10 hover:text-white">{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</header>

<main class="-mt-[65px]">
    {{-- ===================== HERO ===================== --}}
    <section class="relative flex min-h-screen min-h-[100svh] items-center overflow-hidden bg-gradient-to-br from-slate-950 via-indigo-950 to-violet-900 pt-[65px]">
        <div class="pointer-events-none absolute inset-0 opacity-60"
             style="background-image:linear-gradient(rgba(255,255,255,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.06) 1px,transparent 1px);background-size:56px 56px;-webkit-mask-image:radial-gradient(ellipse at 30% 20%,#000 20%,transparent 70%);mask-image:radial-gradient(ellipse at 30% 20%,#000 20%,transparent 70%)"></div>
        <div class="pointer-events-none absolute -left-32 top-10 h-96 w-96 rounded-full bg-indigo-500/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 h-96 w-96 rounded-full bg-violet-500/25 blur-3xl"></div>

        <div class="relative mx-auto w-full max-w-5xl px-5 pb-28 pt-16 text-center sm:px-6 sm:pt-20">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold text-indigo-100">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Sistem Informasi Administrasi Sekolah
            </span>

            <h1 class="mt-7 text-4xl font-extrabold leading-[1.2] tracking-tight text-white sm:text-5xl lg:text-[3.5rem]">
                Administrasi sekolah yang
                <span class="bg-gradient-to-r from-indigo-300 to-violet-300 bg-clip-text text-transparent">rapi,</span><br class="hidden sm:block">
                <span class="bg-gradient-to-r from-violet-300 to-indigo-300 bg-clip-text text-transparent">tercatat,</span>
                dan mudah ditelusuri.
            </h1>

            <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg sm:leading-8">
                Arsip surat, inventaris, pengadaan barang, dan buku induk peserta didik SMPN 03 Haurwangi, semuanya dalam satu sistem.
            </p>

            @php
                $modul = [
                    ['Arsip', 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z'],
                    ['Inventaris', 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
                    ['Pengadaan', 'M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75'],
                    ['Buku Induk', 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25'],
                ];
            @endphp
            <div class="mt-11 flex flex-wrap items-start justify-center gap-x-6 gap-y-5 sm:gap-x-10">
                @foreach ($modul as [$nama, $ikon])
                    <a href="#fitur" class="group flex w-24 flex-col items-center gap-3 text-center focus:outline-none">
                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl border border-white/15 bg-white/10 text-white shadow-lg shadow-black/20 backdrop-blur transition duration-200 group-hover:-translate-y-1 group-hover:border-white/30 group-hover:bg-white/20 group-focus-visible:ring-2 group-focus-visible:ring-white">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/></svg>
                        </span>
                        <span class="text-sm font-medium text-slate-200 transition group-hover:text-white">{{ $nama }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        <a href="#fitur" aria-label="Lihat bagian Fitur" class="absolute bottom-6 left-1/2 flex -translate-x-1/2 items-center justify-center rounded-lg p-3 text-white/70 transition hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
            <svg class="sias-turun h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
        </a>
    </section>

    {{-- ===================== FITUR ===================== --}}
    <section id="fitur" class="scroll-mt-16 bg-white py-20 sm:py-28">
        <div class="mx-auto max-w-6xl px-5 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <span class="inline-flex rounded-full bg-indigo-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-indigo-600 ring-1 ring-indigo-100">Fitur</span>
                <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Satu sistem untuk <span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">empat kebutuhan</span> administrasi</h2>
                <p class="mt-4 text-base leading-relaxed text-slate-600">Semua pekerjaan administrasi harian sekolah dikerjakan di satu tempat, lengkap dengan riwayat yang bisa ditelusuri.</p>
            </div>

            @php
                $fitur = [
                    ['Arsip digital', 'Unggah dan unduh berkas surat, dapatkan nomor agenda otomatis, lalu teruskan ke disposisi Kepala Sekolah.',
                     'from-indigo-500 to-violet-600', 'bg-indigo-400/15', 'shadow-indigo-500/30',
                     'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z'],
                    ['Inventaris', 'Pantau data dan kondisi barang, catat mutasi stok, dan unduh laporan dalam format CSV maupun Excel.',
                     'from-emerald-500 to-teal-600', 'bg-emerald-400/15', 'shadow-emerald-500/30',
                     'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
                    ['Pengadaan barang', 'Dari pengajuan, verifikasi, hingga persetujuan. Barang yang diterima otomatis masuk ke inventaris.',
                     'from-amber-500 to-orange-600', 'bg-amber-400/15', 'shadow-amber-500/30',
                     'M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75'],
                    ['Buku induk', 'Kelola biodata dan nilai semester 1 sampai 6 peserta didik, lengkap dengan impor, ekspor, dan cetak.',
                     'from-rose-500 to-pink-600', 'bg-rose-400/15', 'shadow-rose-500/30',
                     'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25'],
                ];
            @endphp
            <div class="mt-14 grid gap-6 sm:grid-cols-2">
                @foreach ($fitur as [$judul, $isi, $grad, $blob, $bayangan, $ikon])
                    <div class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-8 transition duration-300 hover:-translate-y-1 hover:border-slate-300 hover:shadow-xl hover:shadow-slate-200/70">
                        <div class="pointer-events-none absolute -right-12 -top-12 h-40 w-40 rounded-full {{ $blob }} blur-2xl transition duration-300 group-hover:scale-125"></div>
                        <span class="relative flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br {{ $grad }} text-white shadow-lg {{ $bayangan }}">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/></svg>
                        </span>
                        <h3 class="relative mt-6 text-xl font-bold text-slate-900">{{ $judul }}</h3>
                        <p class="relative mt-2 max-w-md text-[15px] leading-relaxed text-slate-600">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== ALUR PENGADAAN ===================== --}}
    <section id="alur" class="scroll-mt-16 border-y border-slate-200 bg-slate-50 py-20 sm:py-28">
        <div class="mx-auto max-w-6xl px-5 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <span class="inline-flex rounded-full bg-indigo-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-indigo-600 ring-1 ring-indigo-100">Alur pengadaan</span>
                <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Pengadaan barang yang <span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">berjenjang</span> dan transparan</h2>
                <p class="mt-4 text-base leading-relaxed text-slate-600">Setiap pengajuan melewati pemeriksaan dan persetujuan sebelum barang dicatat sebagai inventaris sekolah.</p>
            </div>

            @php
                $alur = [
                    ['Pengajuan', 'Staf Administrasi', 'Mencatat kebutuhan barang beserta alasan pengajuannya.', 'bg-indigo-50 text-indigo-700 ring-indigo-200'],
                    ['Verifikasi', 'PKS Bidang Pengelolaan', 'Memeriksa kelayakan pengajuan sebelum diputuskan.', 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
                    ['Persetujuan', 'Kepala Sekolah', 'Menyetujui atau menolak pengajuan yang sudah diverifikasi.', 'bg-amber-50 text-amber-700 ring-amber-200'],
                    ['Barang diterima', 'Staf Administrasi', 'Dicatat otomatis sebagai barang inventaris beserta mutasi stoknya.', 'bg-indigo-50 text-indigo-700 ring-indigo-200'],
                ];
            @endphp
            <div class="relative mt-16">
                <div class="pointer-events-none absolute left-[12.5%] right-[12.5%] top-6 hidden h-0.5 bg-gradient-to-r from-indigo-300 via-violet-300 to-indigo-300 lg:block"></div>
                <ol class="relative grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
                    @foreach ($alur as $i => [$judul, $aktor, $isi, $chip])
                        <li class="flex flex-col items-center text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 text-base font-extrabold text-white shadow-lg shadow-indigo-500/30 ring-8 ring-slate-50">{{ $i + 1 }}</span>
                            <div class="mt-6 w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                <h3 class="text-lg font-bold text-slate-900">{{ $judul }}</h3>
                                <span class="mt-2 inline-block rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 {{ $chip }}">{{ $aktor }}</span>
                                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $isi }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
            <p class="mx-auto mt-10 max-w-xl rounded-full border border-slate-200 bg-white px-5 py-2.5 text-center text-sm text-slate-500">Pengajuan yang ditolak dapat diperbaiki dan diajukan ulang oleh Staf Administrasi.</p>
        </div>
    </section>

    {{-- ===================== PENGGUNA ===================== --}}
    <section id="pengguna" class="scroll-mt-16 bg-white py-20 sm:py-28">
        <div class="mx-auto max-w-6xl px-5 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <span class="inline-flex rounded-full bg-indigo-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-indigo-600 ring-1 ring-indigo-100">Pengguna</span>
                <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Akses disesuaikan dengan <span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">peran</span></h2>
                <p class="mt-4 text-base leading-relaxed text-slate-600">Setiap pengguna hanya melihat menu dan data yang memang menjadi tanggung jawabnya.</p>
            </div>

            @php
                $peran = [
                    ['Operator Sekolah', 'O', 'from-slate-700 to-slate-900', 'Mengelola akun pengguna, mata pelajaran, dan memantau log aktivitas, serta dapat mengerjakan seluruh tugas Staf Administrasi.'],
                    ['Staf Administrasi', 'S', 'from-indigo-500 to-violet-600', 'Mengelola arsip, inventaris, buku induk, dan mencatat pengajuan pengadaan serta barang yang diterima.'],
                    ['PKS Bidang Pengelolaan', 'P', 'from-emerald-500 to-teal-600', 'Memverifikasi pengajuan pengadaan dan melihat laporan inventaris.'],
                    ['Kepala Sekolah', 'K', 'from-amber-500 to-orange-600', 'Memberikan disposisi arsip, memutuskan pengadaan, serta melihat buku induk dan laporan inventaris.'],
                ];
            @endphp
            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($peran as [$nama, $inisial, $gradasi, $isi])
                    <div class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/70">
                        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r {{ $gradasi }}"></div>
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br {{ $gradasi }} text-xl font-extrabold text-white shadow-md">{{ $inisial }}</span>
                        <h3 class="mt-5 text-base font-bold text-slate-900">{{ $nama }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== AJAKAN LOGIN ===================== --}}
    <section class="pb-20 sm:pb-28">
        <div class="mx-auto max-w-6xl px-5 sm:px-6">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950 to-violet-900 px-6 py-16 text-center sm:px-12 sm:py-20">
                <div class="pointer-events-none absolute inset-0 opacity-60"
                     style="background-image:linear-gradient(rgba(255,255,255,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.06) 1px,transparent 1px);background-size:56px 56px;-webkit-mask-image:radial-gradient(ellipse at center,#000 15%,transparent 70%);mask-image:radial-gradient(ellipse at center,#000 15%,transparent 70%)"></div>
                <div class="pointer-events-none absolute -left-20 -top-20 h-72 w-72 rounded-full bg-indigo-500/25 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -right-16 h-72 w-72 rounded-full bg-violet-500/25 blur-3xl"></div>
                <div class="relative">
                    <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Siap menggunakan SIAS?</h2>
                    <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-slate-300">Masuk dengan akun yang diberikan oleh Operator Sekolah untuk mulai mengelola administrasi.</p>
                    <a href="{{ route('login') }}" class="mt-9 inline-flex items-center rounded-full bg-white px-9 py-3.5 text-base font-semibold text-indigo-700 shadow-lg shadow-black/20 transition hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-950">Login</a>
                </div>
            </div>
        </div>
    </section>
</main>

{{-- ===================== FOOTER ===================== --}}
<footer class="border-t border-slate-200 bg-slate-50">
    <div class="mx-auto max-w-6xl px-5 py-12 sm:px-6">
        <div class="flex flex-col gap-8 md:flex-row md:items-start md:justify-between">
            <div class="max-w-sm">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-base font-extrabold text-white shadow-md shadow-indigo-500/30">S</span>
                    <span class="leading-tight">
                        <span class="block text-sm font-extrabold tracking-wide text-slate-900">SIAS</span>
                        <span class="block text-[11px] font-medium text-slate-500">SMPN 03 Haurwangi</span>
                    </span>
                </a>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">Sistem Informasi Administrasi Sekolah untuk arsip, inventaris, pengadaan barang, dan buku induk.</p>
            </div>
            <nav class="flex flex-wrap gap-x-8 gap-y-3 text-sm font-semibold text-slate-600">
                <a href="#fitur" class="transition hover:text-indigo-600">Fitur</a>
                <a href="#alur" class="transition hover:text-indigo-600">Alur Pengadaan</a>
                <a href="#pengguna" class="transition hover:text-indigo-600">Pengguna</a>
                <a href="{{ route('login') }}" class="transition hover:text-indigo-600">Login</a>
            </nav>
        </div>
        <div class="mt-10 border-t border-slate-200 pt-6 text-center text-xs text-slate-500 md:text-left">&copy; {{ date('Y') }} SMPN 03 Haurwangi</div>
    </div>
</footer>

<script>
    (function () {
        var header = document.getElementById('siteHeader');
        var links = document.querySelectorAll('[data-nav]');
        function onScroll() {
            header.setAttribute('data-scrolled', window.scrollY > 8 ? 'true' : 'false');
        }
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (!e.isIntersecting) return;
                    links.forEach(function (a) {
                        a.setAttribute('data-active', a.getAttribute('href') === '#' + e.target.id ? 'true' : 'false');
                    });
                });
            }, { rootMargin: '-45% 0px -50% 0px' });
            ['fitur', 'alur', 'pengguna'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) io.observe(el);
            });
        }
    })();
    (function () {
        var btn = document.getElementById('menuBtn');
        var nav = document.getElementById('mobileNav');
        if (!btn || !nav) return;
        btn.addEventListener('click', function () {
            var open = nav.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        nav.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                nav.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
            });
        });
    })();
</script>
</body>
</html>