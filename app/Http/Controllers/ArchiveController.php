<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Archive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ArchiveController extends Controller
{
    private function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(array_keys(Archive::KATEGORI))],
            'tanggal_dokumen' => ['required', 'date'],
            'tahun_ajaran' => ['nullable', 'string', 'max:15'],
            'kelas' => ['nullable', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'is_penting' => ['nullable', 'boolean'],
            'berkas' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx', 'max:10240'],
        ];
    }

    public function index(Request $request)
    {
        $filters = $request->only(['q', 'kategori', 'tahun', 'penting']);

        $archives = Archive::filter($filters)
            ->orderByDesc('tanggal_dokumen')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('archives.index', [
            'archives' => $archives,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return view('archives.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $payload = collect($data)->except(['berkas', 'is_penting'])->all();
        $payload['is_penting'] = $request->boolean('is_penting');
        $payload['created_by'] = $request->user()->id;

        if ($request->hasFile('berkas')) {
            $file = $request->file('berkas');
            $payload['file_path'] = $file->store('arsip');
            $payload['file_name'] = basename($file->getClientOriginalName());
            $payload['file_size'] = $file->getSize();
        }

        $archive = Archive::create($payload);
        $archive->update([
            'nomor_agenda' => 'AGD/' . now()->format('Y') . '/' . str_pad($archive->id, 4, '0', STR_PAD_LEFT),
        ]);

        ActivityLog::record('arsip_tambah', "Menambah arsip {$archive->nomor_agenda}: {$archive->judul}");

        return redirect()->route('archives.show', $archive)->with('success', 'Arsip berhasil disimpan.');
    }

    public function show(Archive $archive)
    {
        $archive->load(['creator', 'disposer']);

        return view('archives.show', ['archive' => $archive]);
    }

    public function edit(Archive $archive)
    {
        return view('archives.edit', ['archive' => $archive]);
    }

    public function update(Request $request, Archive $archive)
    {
        $data = $request->validate($this->rules());

        $payload = collect($data)->except(['berkas', 'is_penting'])->all();
        $payload['is_penting'] = $request->boolean('is_penting');

        if ($request->hasFile('berkas')) {
            if ($archive->file_path) {
                Storage::delete($archive->file_path);
            }
            $file = $request->file('berkas');
            $payload['file_path'] = $file->store('arsip');
            $payload['file_name'] = basename($file->getClientOriginalName());
            $payload['file_size'] = $file->getSize();
        }

        $archive->update($payload);
        ActivityLog::record('arsip_ubah', "Mengubah arsip {$archive->nomor_agenda}: {$archive->judul}");

        return redirect()->route('archives.show', $archive)->with('success', 'Arsip berhasil diperbarui.');
    }

    public function destroy(Archive $archive)
    {
        if ($archive->file_path) {
            Storage::delete($archive->file_path);
        }
        $label = "{$archive->nomor_agenda}: {$archive->judul}";
        $archive->delete();

        ActivityLog::record('arsip_hapus', "Menghapus arsip {$label}");

        return redirect()->route('archives.index')->with('success', 'Arsip berhasil dihapus.');
    }

    public function download(Archive $archive)
    {
        abort_unless($archive->file_path && Storage::exists($archive->file_path), 404, 'Berkas tidak tersedia.');

        ActivityLog::record('arsip_unduh', "Mengunduh arsip {$archive->nomor_agenda}");

        return Storage::download($archive->file_path, $archive->file_name);
    }

    public function disposisi(Request $request, Archive $archive)
    {
        $data = $request->validate([
            'disposisi_catatan' => ['required', 'string', 'max:1000'],
        ]);

        $archive->update([
            'disposisi_catatan' => $data['disposisi_catatan'],
            'disposisi_oleh' => $request->user()->id,
            'disposisi_at' => now(),
        ]);

        ActivityLog::record('arsip_disposisi', "Memberi disposisi pada arsip {$archive->nomor_agenda}");

        return back()->with('success', 'Disposisi berhasil disimpan.');
    }
}
