@extends('layouts.app')
@section('title', 'Ubah Arsip')

@section('content')
<div class="mx-auto max-w-4xl">
<x-page-header title="Ubah Arsip" :subtitle="$archive->nomor_agenda">
    <a href="{{ route('archives.show', $archive) }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
</x-page-header>
<form method="POST" action="{{ route('archives.update', $archive) }}" enctype="multipart/form-data" class="card p-5">
    @csrf
    @method('PUT')
    @include('archives._form', ['archive' => $archive])
    <div class="mt-5 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan perubahan</button>
        <a href="{{ route('archives.show', $archive) }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
</div>
@endsection
