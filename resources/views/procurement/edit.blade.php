@extends('layouts.app')
@section('title', 'Ubah Pengajuan')

@section('content')
<x-page-header :title="$procurement->status === 'ditolak' ? 'Perbaiki dan Ajukan Ulang' : 'Ubah Pengajuan'" :subtitle="$procurement->kode">
    <a href="{{ route('procurement.show', $procurement) }}" class="btn btn-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>
</x-page-header>

@if ($procurement->status === 'ditolak')
    <div class="mb-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        <x-icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" />
        <span>Pengajuan ini ditolak. Setelah diperbaiki, pengajuan akan diajukan ulang dari tahap verifikasi.</span>
    </div>
@endif

<form method="POST" action="{{ route('procurement.update', $procurement) }}" class="card p-6">
    @csrf
    @method('PUT')
    @include('procurement._form', ['procurement' => $procurement])
    <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-5">
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="h-4 w-4" /> {{ $procurement->status === 'ditolak' ? 'Simpan dan ajukan ulang' : 'Simpan perubahan' }}</button>
        <a href="{{ route('procurement.show', $procurement) }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
