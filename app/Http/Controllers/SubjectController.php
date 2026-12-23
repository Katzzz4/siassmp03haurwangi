<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        return view('subjects.index', [
            'subjects' => Subject::withCount('grades')->orderBy('urutan')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['kode' => strtoupper((string) $request->input('kode'))]);

        $data = $request->validate([
            'kode' => ['required', 'regex:/^[A-Z0-9_]{2,10}$/', 'unique:subjects,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999', 'unique:subjects,urutan'],
        ], [
            'kode.regex' => 'Kode hanya boleh huruf, angka, atau garis bawah (2-10 karakter).',
            'urutan.unique' => 'Urutan ini sudah dipakai mata pelajaran lain. Pilih nomor urutan yang berbeda.',
        ]);

        // Urutan dikosongkan -> otomatis diletakkan di paling akhir.
        $urutan = $data['urutan'] ?? null;
        if ($urutan === null) {
            $urutan = ((int) Subject::max('urutan')) + 1;
        }

        $subject = Subject::create([
            'kode' => $data['kode'],
            'nama' => $data['nama'],
            'urutan' => (int) $urutan,
            'aktif' => true,
        ]);
        ActivityLog::record('mapel_tambah', "Menambah mata pelajaran {$subject->kode}");

        return back()->with('success', 'Mata pelajaran ditambahkan.');
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999', Rule::unique('subjects', 'urutan')->ignore($subject->id)],
        ], [
            'urutan.unique' => 'Urutan ini sudah dipakai mata pelajaran lain. Pilih nomor urutan yang berbeda.',
        ]);

        $subject->update([
            'nama' => $data['nama'],
            'urutan' => (int) ($data['urutan'] ?? $subject->urutan),
            'aktif' => $request->boolean('aktif'),
        ]);
        ActivityLog::record('mapel_ubah', "Mengubah mata pelajaran {$subject->kode}");

        return back()->with('success', 'Mata pelajaran diperbarui.');
    }

    public function destroy(Subject $subject)
    {
        if ($subject->grades()->exists()) {
            return back()->withErrors(['hapus' => 'Mata pelajaran ini sudah memiliki nilai. Nonaktifkan saja, jangan dihapus.']);
        }

        $kode = $subject->kode;
        $subject->delete();
        ActivityLog::record('mapel_hapus', "Menghapus mata pelajaran {$kode}");

        return back()->with('success', 'Mata pelajaran dihapus.');
    }
}
