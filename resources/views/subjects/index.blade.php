@extends('layouts.app')
@section('title', 'Mata Pelajaran')

@section('content')
<x-page-header title="Mata Pelajaran" subtitle="Daftar mata pelajaran yang muncul pada nilai buku induk. Nonaktifkan, jangan hapus, jika sudah ada nilainya." />

<div class="card mb-6 p-5">
    <h2 class="mb-3 flex items-center gap-2 font-semibold text-slate-900"><x-icon name="plus" class="h-5 w-5 text-indigo-600" /> Tambah mata pelajaran</h2>
    <form method="POST" action="{{ route('subjects.store') }}" class="grid gap-3 md:grid-cols-12">
        @csrf
        <div class="md:col-span-2"><input name="kode" type="text" required maxlength="10" placeholder="Kode (mis. MTK)" value="{{ old('kode') }}" class="input uppercase"></div>
        <div class="md:col-span-6"><input name="nama" type="text" required maxlength="255" placeholder="Nama mata pelajaran" value="{{ old('nama') }}" class="input"></div>
        <div class="md:col-span-2"><input name="urutan" type="number" min="0" max="999" placeholder="Urutan (kosong = otomatis)" title="Nomor urutan tidak boleh sama dengan mata pelajaran lain" value="{{ old('urutan') }}" class="input"></div>
        <div class="md:col-span-2"><button type="submit" class="btn btn-primary w-full"><x-icon name="check" class="h-4 w-4" /> Tambah</button></div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50"><tr><th class="th">Kode</th><th class="th">Nama</th><th class="th">Urutan</th><th class="th">Aktif</th><th class="th text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($subjects as $sub)
                    <tr>
                        <td class="td font-mono text-xs">{{ $sub->kode }} <span class="text-slate-400">({{ $sub->grades_count }} nilai)</span></td>
                        <td class="td"><input form="f{{ $sub->id }}" name="nama" type="text" required maxlength="255" value="{{ $sub->nama }}" class="input"></td>
                        <td class="td w-28"><input form="f{{ $sub->id }}" name="urutan" type="number" min="0" max="999" value="{{ $sub->urutan }}" class="input"></td>
                        <td class="td"><label class="flex items-center gap-2"><input form="f{{ $sub->id }}" type="checkbox" name="aktif" value="1" class="rounded border-slate-300" @checked($sub->aktif)> Aktif</label></td>
                        <td class="td">
                            <div class="flex justify-end gap-2">
                                <button form="f{{ $sub->id }}" type="submit" class="btn btn-secondary btn-sm"><x-icon name="check" class="h-4 w-4" /> Simpan</button>
                                <form method="POST" action="{{ route('subjects.destroy', $sub) }}" data-confirm data-confirm-title="Hapus mata pelajaran?" data-confirm-message="Mata pelajaran ini akan dihapus dari daftar." data-confirm-name="{{ $sub->nama }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"><x-icon name="trash" class="h-4 w-4" /> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@foreach ($subjects as $sub)
    <form method="POST" action="{{ route('subjects.update', $sub) }}" id="f{{ $sub->id }}" class="hidden">@csrf @method('PUT')</form>
@endforeach
@endsection
