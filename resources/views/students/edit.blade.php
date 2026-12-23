@extends('layouts.app')
@section('title', 'Ubah Peserta Didik')

@section('content')
<x-page-header title="Ubah Data Peserta Didik" :subtitle="$student->nama_lengkap">
    <a href="{{ route('students.show', $student) }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
</x-page-header>
<form method="POST" action="{{ route('students.update', $student) }}" class="card p-5">
    @csrf
    @method('PUT')
    @include('students._form', ['student' => $student])
    <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan perubahan</button>
        <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
