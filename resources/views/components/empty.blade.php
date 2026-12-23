@props(['icon' => 'folder', 'text' => 'Belum ada data.'])
<div class="flex flex-col items-center justify-center px-4 py-12 text-center">
    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
        <x-icon :name="$icon" class="h-7 w-7" />
    </div>
    <p class="text-sm text-slate-500">{{ $text }}</p>
</div>
