<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Student;
use App\Models\Subject;
use App\Support\XlsxExport;
use Illuminate\Http\Request;
use App\Rules\NisSekolah;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private function rules(?Student $student = null): array
    {
        // Format NIS (TTTT-KK-NNN) diperiksa untuk data baru atau saat NIS diubah, supaya data lama dengan format berbeda tetap bisa diedit.
        $nisRules = ['required', 'string', 'max:20', Rule::unique('students', 'nis')->ignore($student?->id)];
        if (! $student || request()->input('nis') !== $student->nis) {
            $nisRules[] = new NisSekolah;
        }

        return [
            'nis' => $nisRules,
            'nisn' => ['nullable', 'digits:10', Rule::unique('students', 'nisn')->ignore($student?->id)],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(array_keys(Student::JK))],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'agama' => ['nullable', Rule::in(Student::AGAMA)],
            'alamat' => ['nullable', 'string', 'max:500'],
            'nama_ayah' => ['nullable', 'string', 'max:255'],
            'nama_ibu' => ['nullable', 'string', 'max:255'],
            'nama_wali' => ['nullable', 'string', 'max:255'],
            'asal_sekolah' => ['nullable', 'string', 'max:255'],
            'tahun_masuk' => ['required', 'integer', 'min:2000', 'max:' . (now()->year + 1)],
            'tanggal_masuk' => ['nullable', 'date'],
            'status' => ['required', Rule::in(array_keys(Student::STATUS))],
            'tanggal_status' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** Saran NIS berikutnya (TTTT-KK-NNN) untuk tahun ajaran dan kelas masuk tertentu. */
    public function nisBerikutnya(Request $request)
    {
        $data = $request->validate([
            'tahun' => ['required', 'integer', 'min:2000', 'max:' . (now()->year + 1)],
            'kelas' => ['required', Rule::in(NisSekolah::KELAS_MASUK)],
        ], [], ['tahun' => 'tahun ajaran', 'kelas' => 'kelas masuk']);

        $tahun = (int) $data['tahun'];
        $awalan = sprintf('%02d%02d%s', $tahun % 100, ($tahun + 1) % 100, $data['kelas']);

        $terakhir = Student::where('nis', 'like', $awalan . '%')
            ->whereRaw('LENGTH(nis) = 9')
            ->max('nis');
        $urut = $terakhir ? ((int) substr($terakhir, 6, 3)) + 1 : 1;

        if ($urut > 999) {
            return response()->json(['message' => "Nomor urut untuk tahun ajaran {$tahun}/" . ($tahun + 1) . " kelas {$data['kelas']} sudah mencapai 999."], 422);
        }

        return response()->json(['nis' => $awalan . str_pad((string) $urut, 3, '0', STR_PAD_LEFT), 'urut' => $urut, 'tahun_masuk' => $tahun]);
    }

    public function index(Request $request)
    {
        $filters = $request->only(['q', 'tahun_masuk', 'status']);

        $students = Student::withCount('semesters')
            ->filter($filters)
            ->orderBy('nama_lengkap')
            ->paginate(12)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'filters' => $filters,
            'angkatan' => Student::select('tahun_masuk')->distinct()->orderByDesc('tahun_masuk')->pluck('tahun_masuk'),
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['created_by'] = $request->user()->id;

        $student = Student::create($data);
        ActivityLog::record('siswa_tambah', "Menambah data buku induk NIS {$student->nis}");

        return redirect()->route('students.show', $student)->with('success', 'Data peserta didik berhasil disimpan.');
    }

    /** Menyiapkan data tabel nilai: daftar mapel, matriks nilai, dan keterangan semester. */
    private function nilaiData(Student $student): array
    {
        $student->load('semesters.grades');

        $idMapelBernilai = $student->semesters->flatMap(fn ($s) => $s->grades)->pluck('subject_id')->unique()->values();

        $subjects = Subject::where('aktif', true)
            ->orWhereIn('id', $idMapelBernilai)
            ->orderBy('urutan')->orderBy('nama')
            ->get();

        $matrix = [];
        foreach ($student->semesters as $sem) {
            foreach ($sem->grades as $g) {
                $matrix[$g->subject_id][$sem->semester] = $g->nilai;
            }
        }

        return [
            'student' => $student,
            'subjects' => $subjects,
            'matrix' => $matrix,
            'semMap' => $student->semesters->keyBy('semester'),
        ];
    }

    public function show(Student $student)
    {
        return view('students.show', $this->nilaiData($student));
    }

    public function print(Student $student)
    {
        ActivityLog::record('siswa_cetak', "Mencetak buku induk NIS {$student->nis}");

        return view('students.print', $this->nilaiData($student));
    }

    public function edit(Student $student)
    {
        return view('students.edit', ['student' => $student]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));
        ActivityLog::record('siswa_ubah', "Mengubah data buku induk NIS {$student->nis}");

        return redirect()->route('students.show', $student)->with('success', 'Data peserta didik berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $nis = $student->nis;
        $student->delete();
        ActivityLog::record('siswa_hapus', "Menghapus data buku induk NIS {$nis}");

        return redirect()->route('students.index')->with('success', 'Data peserta didik beserta nilainya berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $filters = $request->only(['q', 'tahun_masuk', 'status']);
        $students = Student::withCount('semesters')->filter($filters)->orderBy('nama_lengkap')->get();

        ActivityLog::record('siswa_ekspor', 'Mengekspor daftar buku induk (CSV), ' . $students->count() . ' baris.');

        $aman = function ($v) {
            $v = (string) $v;
            return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
        };

        return response()->streamDownload(function () use ($students, $aman) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['NIS', 'NISN', 'Nama Lengkap', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Agama', 'Tahun Masuk', 'Status', 'Semester Terisi']);
            foreach ($students as $s) {
                fputcsv($out, [
                    $aman($s->nis), $aman($s->nisn), $aman($s->nama_lengkap), $s->jkLabel(), $aman($s->tempat_lahir),
                    $s->tanggal_lahir->format('d-m-Y'), $aman($s->agama), $s->tahun_masuk, $s->statusLabel(), $s->semesters_count . '/6',
                ]);
            }
            fclose($out);
        }, 'buku-induk-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportXlsx(Request $request)
    {
        $filters = $request->only(['q', 'tahun_masuk', 'status']);
        $students = Student::withCount('semesters')->filter($filters)->orderBy('nama_lengkap')->get();

        ActivityLog::record('siswa_ekspor', 'Mengekspor daftar buku induk (Excel), ' . $students->count() . ' baris.');

        $info = ['Jumlah peserta didik: ' . $students->count()];
        $labelFilter = $filters;
        if (! empty($labelFilter['status'])) {
            $labelFilter['status'] = Student::STATUS[$labelFilter['status']] ?? $labelFilter['status'];
        }
        if ($f = XlsxExport::filterInfo($labelFilter, ['q' => 'Pencarian', 'tahun_masuk' => 'Tahun masuk', 'status' => 'Status'])) {
            array_unshift($info, $f);
        }
        $info[] = 'Dokumen ini memuat data pribadi. Simpan dan musnahkan sesuai ketentuan sekolah.';

        $rows = $students->map(fn ($s) => [
            $s->nis, $s->nisn, $s->nama_lengkap, $s->jkLabel(), $s->tempat_lahir,
            $s->tanggal_lahir, $s->agama, $s->tahun_masuk, $s->statusLabel(), $s->semesters_count . '/6',
        ]);

        return XlsxExport::download(
            'buku-induk-' . now()->format('Ymd') . '.xlsx',
            'Buku Induk',
            'DAFTAR BUKU INDUK PESERTA DIDIK',
            $info,
            [
                ['NIS', 'text'], ['NISN', 'text'], ['Nama Lengkap', 'text'], ['Jenis Kelamin', 'center'],
                ['Tempat Lahir', 'text'], ['Tanggal Lahir', 'date'], ['Agama', 'center'],
                ['Tahun Masuk', 'center'], ['Status', 'center'], ['Semester Terisi', 'center'],
            ],
            $rows,
            [8 => ['Aktif' => '047857', 'Lulus' => '1D4ED8', 'Pindah sekolah' => 'B45309', 'Keluar' => 'BE123C']]
        );
    }
}
