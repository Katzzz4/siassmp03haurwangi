@once
    <style>
        @keyframes sias-alert-masuk { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
        .sias-alert { animation: sias-alert-masuk .25s ease-out; transition: opacity .25s ease, transform .25s ease; }
        .sias-alert.sias-alert-tutup { opacity: 0; transform: translateY(-6px); }
        @media (prefers-reduced-motion: reduce) { .sias-alert { animation: none; transition: none; } }
    </style>
@endonce

@if (session('success'))
    <div data-alert data-auto="6000" role="status" class="sias-alert no-print relative mb-5 flex items-start gap-3 overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-r from-emerald-50 via-white to-white py-3.5 pl-5 pr-3 shadow-sm shadow-emerald-100/60">
        <span class="absolute inset-y-0 left-0 w-1.5 bg-emerald-500"></span>
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
            <x-icon name="check-circle" class="h-5 w-5" />
        </span>
        <div class="min-w-0 flex-1 pt-0.5">
            <p class="text-sm font-semibold text-emerald-900">Berhasil</p>
            <p class="mt-0.5 text-sm text-emerald-700">{{ session('success') }}</p>
        </div>
        <button type="button" data-alert-close aria-label="Tutup pemberitahuan" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-emerald-400 transition hover:bg-emerald-100 hover:text-emerald-700">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>
@endif

@if ($errors->any())
    <div data-alert role="alert" class="sias-alert no-print relative mb-5 flex items-start gap-3 overflow-hidden rounded-2xl border border-rose-200 bg-gradient-to-r from-rose-50 via-white to-white py-3.5 pl-5 pr-3 shadow-sm shadow-rose-100/60">
        <span class="absolute inset-y-0 left-0 w-1.5 bg-rose-500"></span>
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
            <x-icon name="alert" class="h-5 w-5" />
        </span>
        <div class="min-w-0 flex-1 pt-0.5">
            <p class="text-sm font-semibold text-rose-900">Periksa kembali isian Anda</p>
            @if ($errors->count() === 1)
                <p class="mt-0.5 text-sm text-rose-700">{{ $errors->first() }}</p>
            @else
                <ul class="mt-1.5 space-y-1 text-sm text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li class="flex gap-2.5">
                            <span class="mt-[7px] h-1.5 w-1.5 shrink-0 rounded-full bg-rose-400"></span>
                            <span>{{ $error }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        <button type="button" data-alert-close aria-label="Tutup pemberitahuan" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-rose-400 transition hover:bg-rose-100 hover:text-rose-700">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>
@endif

@if (session('success') || $errors->any())
    <script>
        (function () {
            function tutup(el) {
                el.classList.add('sias-alert-tutup');
                setTimeout(function () { el.remove(); }, 250);
            }
            document.querySelectorAll('[data-alert]').forEach(function (el) {
                var b = el.querySelector('[data-alert-close]');
                if (b) b.addEventListener('click', function () { tutup(el); });
                var t = parseInt(el.getAttribute('data-auto') || '0', 10);
                if (t > 0) setTimeout(function () { tutup(el); }, t);
            });
        })();
    </script>
@endif