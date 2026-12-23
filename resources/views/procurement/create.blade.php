@extends('layouts.app')
@section('title', 'Catat Pengajuan')

@section('content')
<x-page-header title="Catat Pengajuan" subtitle="Guru atau unit menyerahkan pengajuan kepada tata usaha; petugas mencatatnya di sini.">
    <a href="{{ route('procurement.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
</x-page-header>
<form method="POST" action="{{ route('procurement.store') }}" class="card p-6">
    @csrf
    @include('procurement._form', ['procurement' => null])
    <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-5">
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan pengajuan</button>
        <a href="{{ route('procurement.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
