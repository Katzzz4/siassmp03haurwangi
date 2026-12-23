@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
<x-page-header title="Pengguna" subtitle="Kelola akun dan peran pengguna sistem.">
    <a href="{{ route('users.create') }}" class="btn btn-primary"><x-icon name="plus" class="h-4 w-4" /> Tambah Pengguna</a>
</x-page-header>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50"><tr><th class="th">Pengguna</th><th class="th">Peran</th><th class="th text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($users as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                <span>
                                    <span class="block font-semibold text-slate-800">{{ $user->name }} @if ($user->id === auth()->id())<span class="badge ml-1 bg-indigo-100 text-indigo-700">Anda</span>@endif</span>
                                    <span class="block text-xs text-slate-500">{{ $user->email }}</span>
                                </span>
                            </div>
                        </td>
                        <td class="td"><span class="badge bg-slate-100 text-slate-700">{{ $user->roleLabel() }}</span></td>
                        <td class="td">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-secondary btn-sm"><x-icon name="pencil" class="h-4 w-4" /> Ubah</a>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" data-confirm data-confirm-title="Hapus pengguna?" data-confirm-message="Akun ini tidak akan bisa digunakan untuk masuk lagi." data-confirm-name="{{ $user->name }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"><x-icon name="trash" class="h-4 w-4" /> Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
