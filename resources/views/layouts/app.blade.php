<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | SIAS SMPN 03 Haurwangi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer components {
            .btn { @apply inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-offset-1; }
            .btn-primary { @apply bg-indigo-600 text-white shadow-sm hover:bg-indigo-700 focus:ring-indigo-500; }
            .btn-secondary { @apply border border-slate-300 bg-white text-slate-700 shadow-sm hover:bg-slate-50 focus:ring-slate-400; }
            .btn-success { @apply bg-emerald-600 text-white shadow-sm hover:bg-emerald-700 focus:ring-emerald-500; }
            .btn-danger { @apply bg-rose-600 text-white shadow-sm hover:bg-rose-700 focus:ring-rose-500; }
            .btn-outline-danger { @apply border border-rose-300 bg-white text-rose-700 hover:bg-rose-50 focus:ring-rose-400; }
            .btn-sm { @apply px-3 py-1.5 text-xs; }
            .input { @apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200; }
            .label { @apply mb-1 block text-sm font-medium text-slate-700; }
            .hint { @apply mt-1 text-xs text-slate-500; }
            .card { @apply rounded-2xl bg-white shadow-sm ring-1 ring-slate-200; }
            .badge { @apply inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold; }
            .th { @apply px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500; }
            .td { @apply px-4 py-3 align-middle; }
            .field-box { @apply rounded-xl bg-slate-50 p-3 ring-1 ring-slate-100; }
        }
        .sidebar-scroll { scrollbar-width: thin; scrollbar-color: transparent transparent; }
        .sidebar-scroll:hover { scrollbar-color: rgba(255,255,255,.18) transparent; }
        .sidebar-scroll::-webkit-scrollbar { width: 6px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: transparent; border-radius: 9999px; }
        .sidebar-scroll:hover::-webkit-scrollbar-thumb { background: rgba(255,255,255,.18); }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,.32); }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
@php
    $u = auth()->user();
    // Menu dikelompokkan per kategori. Kategori tanpa menu yang boleh diakses peran ini otomatis disembunyikan.
    $grup = [
        ['judul' => null, 'menu' => [
            ['Beranda', 'dashboard', 'home', 'dashboard'],
        ]],
        ['judul' => 'Administrasi', 'menu' => $u->hasRole('operator', 'staf', 'kepsek') ? [
            ['Arsip', 'archives.index', 'folder', 'archives.*'],
            ['Buku Induk', 'students.index', 'book', 'students.*'],
        ] : []],
        ['judul' => 'Inventaris', 'menu' => [
            ['Inventaris', 'items.index', 'box', 'items.*'],
            ['Mutasi Barang', 'movements.index', 'swap', 'movements.*'],
            ['Peminjaman', 'loans.index', 'loan', 'loans.*'],
            ['Pengadaan', 'procurement.index', 'cart', 'procurement.*'],
            ['Laporan', 'reports.inventory', 'report', 'reports.*'],
        ]],
        ['judul' => 'Pengelolaan Sistem', 'menu' => $u->hasRole('operator') ? [
            ['Mata Pelajaran', 'subjects.index', 'file', 'subjects.*'],
            ['Pengguna', 'users.index', 'users', 'users.*'],
            ['Log Aktivitas', 'logs.index', 'clock', 'logs.*'],
        ] : []],
    ];
@endphp

<aside id="sidebar" class="no-print fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-gradient-to-b from-slate-900 via-slate-900 to-indigo-950 text-slate-200 transition-transform duration-200 lg:translate-x-0">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-5 py-5">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-400 to-violet-500 text-lg font-extrabold text-white shadow-lg">S</span>
        <span class="leading-tight">
            <span class="block text-base font-bold text-white">SIAS</span>
            <span class="block text-xs text-slate-400">SMPN 03 Haurwangi</span>
        </span>
    </a>

    <nav class="sidebar-scroll flex-1 space-y-1 overflow-y-auto px-3 py-2">
        @foreach ($grup as $g)
            @continue(empty($g['menu']))
            @if ($g['judul'])
                <p class="px-3 pb-1 pt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $g['judul'] }}</p>
            @endif
            @foreach ($g['menu'] as [$label, $route, $icon, $pattern])
                <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs($pattern) ? 'bg-white/10 text-white shadow-inner ring-1 ring-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <x-icon :name="$icon" class="h-5 w-5 shrink-0" />
                    {{ $label }}
                </a>
            @endforeach
        @endforeach
    </nav>

    <div class="border-t border-white/10 p-4">
        <div class="mb-3 flex items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-500/30 text-sm font-bold text-white ring-1 ring-indigo-300/30">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-sm font-semibold text-white">{{ $u->name }}</span>
                <span class="block truncate text-xs text-slate-400">{{ $u->roleLabel() }}</span>
            </span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-white/10 px-3 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
                <x-icon name="logout" class="h-4 w-4" /> Keluar
            </button>
        </form>
    </div>
</aside>

<div class="lg:pl-64 print:pl-0">
    <header class="no-print sticky top-0 z-30 flex items-center gap-3 border-b border-slate-200 bg-white/90 px-4 py-3 backdrop-blur lg:hidden">
        <button id="menuBtn" type="button" class="rounded-lg border border-slate-300 p-2 text-slate-700" aria-label="Buka menu">
            <x-icon name="menu" class="h-5 w-5" />
        </button>
        <span class="font-bold text-slate-900">SIAS <span class="font-normal text-slate-500">SMPN 03 Haurwangi</span></span>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 lg:px-8">
        @include('partials.alerts')
        @yield('content')
    </main>

    <footer class="no-print mx-auto max-w-7xl px-4 pb-8 text-xs text-slate-400 lg:px-8">
        Prototipe kerja praktik. Data pada versi demo adalah data dummy.
    </footer>
</div>

{{-- Modal konfirmasi hapus (pengganti confirm() bawaan browser) --}}
<div id="confirmModal" class="no-print fixed inset-0 z-[100] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
    <div data-close class="absolute inset-0 bg-slate-900/50 opacity-0 backdrop-blur-sm transition-opacity duration-200"></div>
    <div data-panel class="relative w-full max-w-md scale-95 rounded-2xl bg-white p-6 text-center opacity-0 shadow-2xl ring-1 ring-slate-200 transition duration-200">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-100 text-rose-600 ring-8 ring-rose-50">
            <x-icon name="trash" class="h-7 w-7" />
        </span>
        <h3 id="confirmTitle" class="mt-4 text-lg font-bold text-slate-900">Hapus data?</h3>
        <p id="confirmName" class="mx-auto mt-2 hidden max-w-full truncate rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-semibold text-slate-700"></p>
        <p id="confirmMessage" class="mt-3 text-sm leading-relaxed text-slate-500"></p>
        <p class="mt-1 text-xs font-medium text-rose-600">Tindakan ini tidak dapat dibatalkan.</p>
        <div class="mt-6 grid grid-cols-2 gap-3">
            <button type="button" data-close class="btn btn-secondary">Batal</button>
            <button type="button" id="confirmOk" class="btn btn-danger"><x-icon name="trash" class="h-4 w-4" /> Ya, hapus</button>
        </div>
    </div>
</div>

<script>
    document.getElementById('menuBtn').addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
    });
    // Seluruh baris tabel bisa diklik (selain tombol/tautan di dalamnya).
    document.querySelectorAll('tr[data-href]').forEach(function (row) {
        row.addEventListener('click', function (e) {
            if (e.target.closest('a, button, form, input, select, label')) { return; }
            window.location.href = row.dataset.href;
        });
    });

    // Modal konfirmasi hapus: aktif untuk setiap <form data-confirm>.
    (function () {
        var modal = document.getElementById('confirmModal');
        var backdrop = modal.querySelector('[data-close]');
        var panel = modal.querySelector('[data-panel]');
        var okBtn = document.getElementById('confirmOk');
        var pending = null;
        var lastFocus = null;

        function open(form) {
            pending = form;
            lastFocus = document.activeElement;
            document.getElementById('confirmTitle').textContent = form.dataset.confirmTitle || 'Hapus data?';
            document.getElementById('confirmMessage').textContent = form.dataset.confirmMessage || '';
            var nameEl = document.getElementById('confirmName');
            nameEl.textContent = form.dataset.confirmName || '';
            nameEl.classList.toggle('hidden', !form.dataset.confirmName);
            okBtn.disabled = false;
            modal.classList.remove('hidden'); modal.classList.add('flex');
            requestAnimationFrame(function () {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('opacity-0', 'scale-95');
            });
            modal.querySelector('button[data-close]').focus();
            document.body.classList.add('overflow-hidden');
        }
        function close() {
            backdrop.classList.add('opacity-0');
            panel.classList.add('opacity-0', 'scale-95');
            setTimeout(function () {
                modal.classList.add('hidden'); modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }, 180);
            pending = null;
            if (lastFocus) { lastFocus.focus(); }
        }

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (form.dataset.confirmed === '1') { return; }
                e.preventDefault();
                open(form);
            });
        });
        modal.querySelectorAll('[data-close]').forEach(function (el) { el.addEventListener('click', close); });
        okBtn.addEventListener('click', function () {
            if (!pending) { return; }
            okBtn.disabled = true;
            okBtn.innerHTML = 'Menghapus...';
            pending.dataset.confirmed = '1';
            pending.submit();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && pending) { close(); }
        });
    })();
</script>
</body>
</html>