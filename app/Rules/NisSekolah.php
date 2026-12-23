<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;


class NisSekolah implements ValidationRule
{
    public const KELAS_MASUK = ['07', '08', '09'];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $nis = trim((string) $value);

        if (! preg_match('/^\d{9}$/', $nis)) {
            $fail('NIS harus 9 digit angka dengan format tahun ajaran (4 digit), kelas masuk (07 sampai 09), dan nomor urut (3 digit), contoh 252607001.');

            return;
        }

        $awal = (int) substr($nis, 0, 2);
        $akhir = (int) substr($nis, 2, 2);
        if ($akhir !== ($awal + 1) % 100) {
            $fail('Empat digit pertama NIS harus tahun ajaran yang berurutan, contoh 2526 untuk tahun ajaran 2025/2026.');

            return;
        }

        if (! in_array(substr($nis, 4, 2), self::KELAS_MASUK, true)) {
            $fail('Kelas masuk pada NIS (digit ke-5 dan ke-6) harus 07, 08, atau 09.');

            return;
        }

        if (substr($nis, 6, 3) === '000') {
            $fail('Nomor urut pada NIS (3 digit terakhir) harus antara 001 dan 999.');
        }
    }
}
