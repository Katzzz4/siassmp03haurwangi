@extends('layouts.app')
@section('title', 'Tambah Arsip')

@section('content')
<div class="mx-auto max-w-4xl">
<x-page-header title="Tambah Arsip" subtitle="Catat dokumen baru beserta berkasnya.">
    <a href="{{ route('archives.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
</x-page-header>
<form method="POST" action="{{ route('archives.store') }}" enctype="multipart/form-data" class="card p-5">
    @csrf
    @include('archives._form', ['archive' => null])
    <div class="mt-5 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan arsip</button>
        <a href="{{ route('archives.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
</div>
@endsection
