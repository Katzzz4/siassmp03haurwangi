@extends('layouts.app')
@section('title', 'Tambah Barang')

@section('content')
<x-page-header title="Tambah Barang" subtitle="Catat barang baru ke inventaris sekolah.">
    <a href="{{ route('items.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
</x-page-header>
<form method="POST" action="{{ route('items.store') }}" class="card p-6">
    @csrf
    @include('items._form', ['item' => null])
    <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-5">
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan barang</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
