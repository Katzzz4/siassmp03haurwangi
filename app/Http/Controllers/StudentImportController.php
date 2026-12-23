<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\StudentSemester;
use App\Models\Subject;
use App\Rules\NisSekolah;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentImportController extends Controller
{
    private const MAKS_BARIS = 2000;
    private const KOLOM_BIODATA = ['nis', 'nisn', 'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'nama_ayah', 'nama_ibu', 'nama_wali', 'asal_sekolah', 'tahun_masuk', 'tanggal_masuk', 'status'];

    public function form()
    {
        return view('students.import', [
            'subjects' => Subject::where('aktif', true)->orderBy('urutan')->orderBy('nama')->get(),
        ]);
    }

    // ---------------------------------------------------------------- template
    public function templateBiodata()
    {
        return $this->csvDownload('template-biodata-buku-induk.csv', [
            self::KOLOM_BIODATA,
            ['262707001', '', 'Peserta Didik Contoh (dummy)', 'L', 'Cianjur', '2013-05-20', 'Islam', 'Alamat contoh', '', '', '', 'SD Contoh', '2026', '2026-07-13', 'aktif'],
        ]);
    }

    public function templateNilai()
    {
        $kode = Subject::where('aktif', true)->orderBy('urutan')->orderBy('nama')->pluck('kode')->map(fn ($k) => Str::lower($k))->all();
        $contoh = array_merge(['262707001', '1', 'VII-A', '2026/2027'], array_fill(0, count($kode), '80'));

        return $this->csvDownload('template-nilai-buku-induk.csv', [
            array_merge(['nis', 'semester', 'kelas', 'tahun_ajaran'], $kode),
            $contoh,
        ]);
    }

    private function csvDownload(string $nama, array $rows)
    {
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            // Pemisah titik koma: Excel dengan pengaturan regional Indonesia memakainya sebagai pemisah kolom,
            // sehingga templat langsung terbuka per kolom (bukan menumpuk di satu kolom). Impor tetap bisa membaca koma maupun titik koma.
            foreach ($rows as $r) {
                fputcsv($out, $r, ';');
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ---------------------------------------------------------------- pembaca CSV
    /** Membaca CSV (pemisah koma atau titik koma terdeteksi otomatis). */
    private function bacaCsv(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'r');
        $first = (string) fgets($handle);
        rewind($handle);
        $first = preg_replace('/^\xEF\xBB\xBF/', '', $first);
        $delim = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';

        $bersih = function ($v) {
            $v = trim((string) $v);
            return mb_check_encoding($v, 'UTF-8') ? $v : mb_convert_encoding($v, 'UTF-8', 'Windows-1252');
        };

        $header = [];
        $rows = [];
        $n = 0;
        while (($data = fgetcsv($handle, 0, $delim)) !== false) {
            $n++;
            if ($n === 1) {
                $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $data[0]);
                $header = array_map(fn ($h) => Str::lower($bersih($h)), $data);
                continue;
            }
            if (count(array_filter($data, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            if (count($rows) >= self::MAKS_BARIS) {
                fclose($handle);
                throw ValidationException::withMessages(['berkas' => 'Maksimal ' . self::MAKS_BARIS . ' baris data per berkas.']);
            }
            $assoc = [];
            foreach ($header as $i => $h) {
                $assoc[$h] = isset($data[$i]) ? $bersih($data[$i]) : '';
            }
            $rows[] = ['baris' => $n, 'data' => $assoc];
        }
        fclose($handle);

        return [$header, $rows, $delim];
    }

    private function tanggal(?string $v): ?string
    {
        $v = trim((string) $v);
        if ($v === '') {
            return null;
        }
        foreach (['Y-m-d', 'd-m-Y', 'd/m/Y', 'j/n/Y', 'j-n-Y'] as $format) {
            $d = \DateTime::createFromFormat('!' . $format, $v);
            $err = \DateTime::getLastErrors();
            if ($d && (! $err || ($err['warning_count'] === 0 && $err['error_count'] === 0))) {
                return $d->format('Y-m-d');
            }
        }

        return null;
    }

    private function kosongJadiNull(?string $v): ?string
    {
        $v = trim((string) $v);

        return $v === '' ? null : $v;
    }

    private function laporan(int $dibuat, int $diperbarui, array $galat, string $info = ''): array
    {
        return ['dibuat' => $dibuat, 'diperbarui' => $diperbarui, 'gagal' => count($galat), 'galat' => array_slice($galat, 0, 30), 'info' => $info];
    }

    // ---------------------------------------------------------------- impor biodata
    public function importBiodata(Request $request)
    {
        $request->validate(['berkas' => ['required', 'file', 'mimes:csv,txt', 'max:2048']]);

        [$header, $rows] = $this->bacaCsv($request->file('berkas'));

        $wajib = ['nis', 'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'tahun_masuk'];
        $kurang = array_diff($wajib, $header);
        if ($kurang) {
            throw ValidationException::withMessages(['berkas' => 'Kolom wajib tidak ditemukan: ' . implode(', ', $kurang) . '. Gunakan templat yang disediakan.']);
        }

        $dibuat = $diperbarui = 0;
        $galat = [];

        foreach ($rows as ['baris' => $baris, 'data' => $r]) {
            $jk = Str::upper($r['jenis_kelamin'] ?? '');
            $jk = in_array($jk, ['L', 'LAKI-LAKI', 'LAKI'], true) ? 'L' : (in_array($jk, ['P', 'PEREMPUAN'], true) ? 'P' : $jk);
            $status = Str::lower($r['status'] ?? '') ?: 'aktif';
            $agama = $this->kosongJadiNull($r['agama'] ?? null);
            $agama = $agama ? Str::ucfirst(Str::lower($agama)) : null;

            $payload = [
                'nis' => $r['nis'] ?? '',
                'nisn' => $this->kosongJadiNull($r['nisn'] ?? null),
                'nama_lengkap' => $r['nama_lengkap'] ?? '',
                'jenis_kelamin' => $jk,
                'tempat_lahir' => $r['tempat_lahir'] ?? '',
                'tanggal_lahir' => $this->tanggal($r['tanggal_lahir'] ?? null),
                'agama' => $agama,
                'alamat' => $this->kosongJadiNull($r['alamat'] ?? null),
                'nama_ayah' => $this->kosongJadiNull($r['nama_ayah'] ?? null),
                'nama_ibu' => $this->kosongJadiNull($r['nama_ibu'] ?? null),
                'nama_wali' => $this->kosongJadiNull($r['nama_wali'] ?? null),
                'asal_sekolah' => $this->kosongJadiNull($r['asal_sekolah'] ?? null),
                'tahun_masuk' => $r['tahun_masuk'] ?? '',
                'tanggal_masuk' => $this->tanggal($r['tanggal_masuk'] ?? null),
                'status' => $status,
            ];

            // NIS yang sudah ada di buku induk boleh diperbarui; NIS baru wajib berformat TTTT-KK-NNN.
            $nisRules = ['required', 'string', 'max:20'];
            if (! Student::where('nis', $payload['nis'])->exists()) {
                $nisRules[] = new NisSekolah;
            }

            $v = Validator::make($payload, [
                'nis' => $nisRules,
                'nisn' => ['nullable', 'digits:10'],
                'nama_lengkap' => ['required', 'string', 'max:255'],
                'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
                'tempat_lahir' => ['required', 'string', 'max:100'],
                'tanggal_lahir' => ['required', 'date'],
                'agama' => ['nullable', Rule::in(Student::AGAMA)],
                'alamat' => ['nullable', 'string', 'max:500'],
                'nama_ayah' => ['nullable', 'string', 'max:255'],
                'nama_ibu' => ['nullable', 'string', 'max:255'],
                'nama_wali' => ['nullable', 'string', 'max:255'],
                'asal_sekolah' => ['nullable', 'string', 'max:255'],
                'tahun_masuk' => ['required', 'integer', 'min:2000', 'max:' . (now()->year + 1)],
                'tanggal_masuk' => ['nullable', 'date'],
                'status' => ['required', Rule::in(array_keys(Student::STATUS))],
            ], [], [
                'nis' => 'NIS', 'nisn' => 'NISN', 'nama_lengkap' => 'nama lengkap', 'jenis_kelamin' => 'jenis kelamin',
                'tempat_lahir' => 'tempat lahir', 'tanggal_lahir' => 'tanggal lahir (format YYYY-MM-DD atau DD-MM-YYYY)',
                'tahun_masuk' => 'tahun masuk',
            ]);

            if ($v->fails()) {
                $galat[] = "Baris {$baris}: " . $v->errors()->first();
                continue;
            }

            if ($payload['nisn'] && Student::where('nisn', $payload['nisn'])->where('nis', '!=', $payload['nis'])->exists()) {
                $galat[] = "Baris {$baris}: NISN {$payload['nisn']} sudah dipakai peserta didik lain.";
                continue;
            }

            $student = Student::updateOrCreate(['nis' => $payload['nis']], collect($payload)->except('nis')->all());
            if ($student->wasRecentlyCreated) {
                $student->update(['created_by' => $request->user()->id]);
                $dibuat++;
            } else {
                $diperbarui++;
            }
        }

        ActivityLog::record('siswa_impor', "Impor biodata buku induk: {$dibuat} baru, {$diperbarui} diperbarui, " . count($galat) . ' gagal.');

        return back()->with('import_result', $this->laporan($dibuat, $diperbarui, $galat))->with('import_jenis', 'biodata');
    }

    // ---------------------------------------------------------------- impor nilai
    public function importNilai(Request $request)
    {
        $request->validate(['berkas' => ['required', 'file', 'mimes:csv,txt', 'max:2048']]);

        [$header, $rows] = $this->bacaCsv($request->file('berkas'));

        $kurang = array_diff(['nis', 'semester', 'kelas', 'tahun_ajaran'], $header);
        if ($kurang) {
            throw ValidationException::withMessages(['berkas' => 'Kolom wajib tidak ditemukan: ' . implode(', ', $kurang) . '. Gunakan templat yang disediakan.']);
        }

        $peta = Subject::where('aktif', true)->get()->keyBy(fn ($s) => Str::lower($s->kode));
        $kolomMapel = array_values(array_filter($header, fn ($h) => $peta->has($h)));
        $diabaikan = array_values(array_diff($header, ['nis', 'semester', 'kelas', 'tahun_ajaran'], $kolomMapel));

        if (! $kolomMapel) {
            throw ValidationException::withMessages(['berkas' => 'Tidak ada kolom kode mata pelajaran yang dikenali. Cek menu Mata Pelajaran untuk kode yang berlaku.']);
        }

        $baru = $diperbarui = $sel = 0;
        $galat = [];

        foreach ($rows as ['baris' => $baris, 'data' => $r]) {
            $student = Student::where('nis', $r['nis'] ?? '')->first();
            if (! $student) {
                $galat[] = "Baris {$baris}: NIS '" . ($r['nis'] ?? '') . "' tidak ditemukan di buku induk.";
                continue;
            }

            $semester = (int) ($r['semester'] ?? 0);
            $kelas = $r['kelas'] ?? '';
            $ta = $r['tahun_ajaran'] ?? '';

            if ($semester < 1 || $semester > Student::JUMLAH_SEMESTER) {
                $galat[] = "Baris {$baris}: semester harus 1 sampai 6.";
                continue;
            }
            if ($kelas === '' || mb_strlen($kelas) > 20) {
                $galat[] = "Baris {$baris}: kelas wajib diisi (maksimal 20 karakter).";
                continue;
            }
            if (! preg_match('/^(\d{4})\/(\d{4})$/', $ta, $m) || (int) $m[2] !== (int) $m[1] + 1) {
                $galat[] = "Baris {$baris}: tahun ajaran harus berformat 2025/2026.";
                continue;
            }

            $nilai = [];
            $salah = null;
            foreach ($kolomMapel as $kode) {
                $v = trim((string) ($r[$kode] ?? ''));
                if ($v === '') {
                    continue;
                }
                $v = str_replace(',', '.', $v);
                if (! is_numeric($v) || (float) $v < 0 || (float) $v > 100) {
                    $salah = "Baris {$baris}: nilai '{$r[$kode]}' pada kolom {$kode} tidak valid (harus 0-100).";
                    break;
                }
                $nilai[$peta[$kode]->id] = (float) $v;
            }
            if ($salah) {
                $galat[] = $salah;
                continue;
            }
            if (! $nilai) {
                $galat[] = "Baris {$baris}: tidak ada nilai yang terisi.";
                continue;
            }

            DB::transaction(function () use ($student, $semester, $kelas, $ta, $nilai, &$baru, &$diperbarui, &$sel) {
                $sem = StudentSemester::updateOrCreate(
                    ['student_id' => $student->id, 'semester' => $semester],
                    ['kelas' => $kelas, 'tahun_ajaran' => $ta]
                );
                $sem->wasRecentlyCreated ? $baru++ : $diperbarui++;

                foreach ($nilai as $subjectId => $angka) {
                    StudentGrade::updateOrCreate(
                        ['student_semester_id' => $sem->id, 'subject_id' => $subjectId],
                        ['nilai' => $angka]
                    );
                    $sel++;
                }
            });
        }

        ActivityLog::record('nilai_impor', "Impor nilai buku induk: {$baru} semester baru, {$diperbarui} diperbarui, {$sel} nilai, " . count($galat) . ' baris gagal.');

        $info = "{$sel} nilai disimpan." . ($diabaikan ? ' Kolom yang tidak dikenali dan diabaikan: ' . implode(', ', $diabaikan) . '.' : '');

        return back()->with('import_result', $this->laporan($baru, $diperbarui, $galat, $info))->with('import_jenis', 'nilai');
    }
}