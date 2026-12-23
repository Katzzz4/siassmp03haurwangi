@extends('layouts.app')
@section('title', 'Tambah Pengguna')

@section('content')
<x-page-header title="Tambah Pengguna" subtitle="Buat akun baru untuk petugas sekolah.">
    <a href="{{ route('users.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
</x-page-header>
<form method="POST" action="{{ route('users.store') }}" class="card p-6">
    @csrf
    @include('users._form', ['user' => null])
    <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-5">
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
