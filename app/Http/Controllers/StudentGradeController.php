<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\StudentSemester;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentGradeController extends Controller
{
    private function cekSemester(int $semester): void
    {
        abort_unless($semester >= 1 && $semester <= Student::JUMLAH_SEMESTER, 404);
    }

    /** Mapel aktif ditambah mapel nonaktif yang sudah punya nilai pada semester ini. */
    private function daftarMapel(?StudentSemester $sem)
    {
        $idBernilai = $sem ? $sem->grades->pluck('subject_id') : collect();

        return Subject::where('aktif', true)
            ->orWhereIn('id', $idBernilai)
            ->orderBy('urutan')->orderBy('nama')
            ->get();
    }

    public function edit(Student $student, int $semester)
    {
        $this->cekSemester($semester);

        $sem = $student->semesters()->where('semester', $semester)->with('grades')->first();

        return view('students.grades', [
            'student' => $student,
            'semester' => $semester,
            'sem' => $sem,
            'subjects' => $this->daftarMapel($sem),
            'nilai' => $sem ? $sem->grades->pluck('nilai', 'subject_id') : collect(),
            'kelasBawaan' => Student::tingkatKelas($semester) . '-A',
            'tahunBawaan' => $student->tahunAjaranBawaan($semester),
        ]);
    }

    public function update(Request $request, Student $student, int $semester)
    {
        $this->cekSemester($semester);

        $data = $request->validate([
            'kelas' => ['required', 'string', 'max:20'],
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/', function ($attr, $value, $fail) {
                [$a, $b] = array_map('intval', explode('/', $value));
                if ($b !== $a + 1) {
                    $fail('Tahun ajaran harus berurutan, misalnya 2025/2026.');
                }
            }],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'nilai' => ['nullable', 'array'],
            'nilai.*' => ['nullable', 'numeric', 'between:0,100'],
        ], [
            'nilai.*.numeric' => 'Nilai harus berupa angka.',
            'nilai.*.between' => 'Nilai harus antara 0 dan 100.',
        ]);

        $sem = $student->semesters()->where('semester', $semester)->with('grades')->first();
        $subjects = $this->daftarMapel($sem);

        $input = $data['nilai'] ?? [];
        $adaIsi = collect($input)->contains(fn ($v) => $v !== null && $v !== '');
        if (! $adaIsi) {
            throw ValidationException::withMessages(['nilai' => 'Isi minimal satu nilai mata pelajaran.']);
        }

        DB::transaction(function () use ($student, $semester, $data, $subjects, $input) {
            $sem = StudentSemester::updateOrCreate(
                ['student_id' => $student->id, 'semester' => $semester],
                ['kelas' => $data['kelas'], 'tahun_ajaran' => $data['tahun_ajaran'], 'catatan' => $data['catatan'] ?? null]
            );

            foreach ($subjects as $subject) {
                $nilai = $input[$subject->id] ?? null;

                if ($nilai === null || $nilai === '') {
                    StudentGrade::where('student_semester_id', $sem->id)->where('subject_id', $subject->id)->delete();
                } else {
                    StudentGrade::updateOrCreate(
                        ['student_semester_id' => $sem->id, 'subject_id' => $subject->id],
                        ['nilai' => $nilai]
                    );
                }
            }
        });

        ActivityLog::record('nilai_simpan', "Menyimpan nilai semester {$semester} untuk NIS {$student->nis}");

        return redirect()->route('students.show', $student)->with('success', "Nilai semester {$semester} berhasil disimpan.");
    }
}
