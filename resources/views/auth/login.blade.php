<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | SIAS SMPN 03 Haurwangi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        }
    </script>
</head>
<body class="min-h-screen bg-white font-sans text-slate-600 antialiased">
<div class="grid min-h-screen lg:grid-cols-2">

    {{-- Panel kiri: sama dengan hero landing --}}
    <div class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-950 via-indigo-950 to-violet-900 p-12 text-white lg:flex">
        <div class="pointer-events-none absolute inset-0 opacity-60"
             style="background-image:linear-gradient(rgba(255,255,255,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.06) 1px,transparent 1px);background-size:56px 56px;-webkit-mask-image:radial-gradient(ellipse at 30% 30%,#000 20%,transparent 75%);mask-image:radial-gradient(ellipse at 30% 30%,#000 20%,transparent 75%)"></div>
        <div class="pointer-events-none absolute -left-32 top-10 h-96 w-96 rounded-full bg-indigo-500/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 h-96 w-96 rounded-full bg-violet-500/25 blur-3xl"></div>

        <a href="{{ url('/') }}" class="relative flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-400 to-violet-500 text-lg font-extrabold shadow-lg shadow-indigo-500/30 ring-1 ring-white/30">S</span>
            <span class="leading-tight">
                <span class="block text-sm font-extrabold tracking-wide">SIAS</span>
                <span class="block text-[11px] font-medium text-slate-300">SMPN 03 Haurwangi</span>
            </span>
        </a>

        <div class="relative">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-100">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Sistem Informasi Administrasi Sekolah
            </span>
            <h1 class="mt-6 text-4xl font-extrabold leading-[1.15] tracking-tight xl:text-5xl">
                Administrasi sekolah yang
                <span class="bg-gradient-to-r from-indigo-300 to-violet-300 bg-clip-text text-transparent">rapi dan mudah ditelusuri.</span>
            </h1>
            <p class="mt-5 max-w-md leading-relaxed text-slate-300">Arsip, inventaris, dan pengadaan barang dalam satu tempat.</p>
        </div>

        <p class="relative text-xs font-medium text-slate-400">&copy; {{ date('Y') }} SMPN 03 Haurwangi</p>
    </div>

    {{-- Panel kanan: form --}}
    <div class="relative flex flex-col bg-slate-50">
        <div class="h-1 bg-gradient-to-r from-indigo-500 via-violet-500 to-indigo-500 lg:hidden"></div>

        <div class="flex flex-1 items-center justify-center px-6 py-12 sm:px-10">
            <div class="w-full max-w-md">
                <a href="{{ url('/') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-base font-extrabold text-white shadow-md shadow-indigo-500/30">S</span>
                    <span class="leading-tight">
                        <span class="block text-sm font-extrabold tracking-wide text-slate-900">SIAS</span>
                        <span class="block text-[11px] font-medium text-slate-500">SMPN 03 Haurwangi</span>
                    </span>
                </a>

                <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/60 sm:p-10">
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Selamat datang kembali</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Masuk untuk melanjutkan ke SIAS.</p>

                    @if ($errors->any())
                        <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}" class="mt-7 space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com"
                                       class="w-full rounded-xl border border-slate-300 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 placeholder-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Kata sandi</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"
                                       class="w-full rounded-xl border border-slate-300 bg-white py-3 pl-11 pr-12 text-sm text-slate-900 placeholder-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                <button type="button" id="togglePw" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-indigo-600">
                                    <svg id="eyeOn" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <svg id="eyeOff" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-full bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-indigo-500/30 transition hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Masuk</button>
                    </form>
                </div>

                <p class="mt-6 text-center text-sm text-slate-500">
                    <a href="{{ url('/') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Kembali ke beranda</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var btn = document.getElementById('togglePw');
        var input = document.getElementById('password');
        var on = document.getElementById('eyeOn');
        var off = document.getElementById('eyeOff');
        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            on.classList.toggle('hidden', show);
            off.classList.toggle('hidden', !show);
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    })();
</script>
</body>
</html>
