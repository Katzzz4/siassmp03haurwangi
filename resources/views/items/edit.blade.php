@extends('layouts.app')
@section('title', 'Ubah Barang')

@section('content')
<x-page-header title="Ubah Barang" :subtitle="$item->kode">
    <a href="{{ route('items.show', $item) }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
</x-page-header>
<form method="POST" action="{{ route('items.update', $item) }}" class="card p-6">
    @csrf
    @method('PUT')
    @include('items._form', ['item' => $item])
    <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-5">
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan perubahan</button>
        <a href="{{ route('items.show', $item) }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
