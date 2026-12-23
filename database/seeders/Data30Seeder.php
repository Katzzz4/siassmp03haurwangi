<?php

namespace Database\Seeders;

use App\Models\Archive;
use App\Models\Item;
use App\Models\ItemCheck;
use App\Models\Loan;
use App\Models\ProcurementRequest;
use App\Models\StockMovement;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\StudentSemester;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Lanjutan DatabaseSeeder: melengkapi data DUMMY sampai 30 pada pengguna, arsip,
 * inventaris, peminjaman, pengadaan, dan buku induk dengan penomoran dan pola data yang sama.
 * Dipanggil otomatis oleh DatabaseSeeder (php artisan migrate:fresh --seed).
 * Aman dijalankan ulang: data hanya ditambah jika jumlahnya masih kurang.
 */
class Data30Seeder extends Seeder
{
    private const TARGET = 30;

    /** Lokasi per kategori, mengikuti lokasi pada data awal. */
    private const LOKASI = [
        'Perabot' => 'Ruang Kelas', 'Elektronik' => 'Ruang Tata Usaha', 'Alat Pembelajaran' => 'Ruang Guru',
        'Alat Olahraga' => 'Gudang Olahraga', 'Buku dan Perpustakaan' => 'Perpustakaan',
        'Peralatan Laboratorium' => 'Laboratorium IPA', 'Lainnya' => 'Ruang Tata Usaha',
    ];

    public function run(): void
    {
        $staf = User::where('role', 'staf')->first();
        $pks = User::where('role', 'pks')->first();
        $kepsek = User::where('role', 'kepsek')->first();

        if (! $staf || ! $pks || ! $kepsek || Subject::count() === 0) {
            $this->command->error('Jalankan dulu seeder utama: php artisan db:seed');

            return;
        }

        Auth::setUser($staf);

        DB::transaction(function () use ($staf, $pks, $kepsek) {
            $this->pengguna();
            $this->arsip($staf, $kepsek);
            $this->pengadaan($staf, $pks, $kepsek);
            $this->inventaris($staf);
            $this->peminjaman($staf);
            $this->siswa($staf);
        });
    }

    private function kurang(string $model): int
    {
        return max(0, self::TARGET - $model::count());
    }

    private function pengguna(): void
    {
        for ($i = 1, $n = $this->kurang(User::class); $n > 0; $i++) {
            $email = "dummy{$i}@sias.test";
            if (User::where('email', $email)->exists()) {
                continue;
            }
            User::create(['name' => "Staf Contoh {$i} (Dummy)", 'email' => $email, 'password' => 'password123', 'role' => 'staf']);
            $n--;
        }
    }

    private function arsip(User $staf, User $kepsek): void
    {
        $judul = [
            'kesiswaan' => 'Daftar Hadir Peserta Didik',
            'kepegawaian' => 'Surat Tugas Guru',
            'kurikulum_nilai' => 'Rekap Nilai Kelas',
            'keuangan' => 'Laporan Penggunaan Dana BOS',
            'umum' => 'Surat Undangan Rapat',
        ];
        $kategori = array_keys($judul);

        for ($i = 0, $n = $this->kurang(Archive::class); $i < $n; $i++) {
            $kat = $kategori[$i % 5];
            $penting = $i % 4 === 0;
            $a = Archive::create([
                'judul' => $judul[$kat] . ' ' . ($i + 1) . ' (Dummy)',
                'kategori' => $kat,
                'tanggal_dokumen' => now()->subDays($i * 5 + 1)->toDateString(),
                'tahun_ajaran' => in_array($kat, ['kesiswaan', 'kurikulum_nilai'], true) ? '2026/2027' : null,
                'kelas' => $kat === 'kurikulum_nilai' ? ['VII-A', 'VIII-B', 'IX-A'][$i % 3] : null,
                'keterangan' => 'Data dummy untuk demo aplikasi.',
                'is_penting' => $penting,
                'created_by' => $staf->id,
            ]);
            $a->update(['nomor_agenda' => 'AGD/' . now()->year . '/' . str_pad($a->id, 4, '0', STR_PAD_LEFT)]);

            // Sebagian arsip penting sudah didisposisi, sebagian belum.
            if ($penting && $i % 8 === 0) {
                $a->update(['disposisi_catatan' => 'Mohon ditindaklanjuti.', 'disposisi_oleh' => $kepsek->id, 'disposisi_at' => now()]);
            }
        }
    }

    private function inventaris(User $staf): void
    {
        // nama, kategori, jenis, boleh dipinjam, jumlah
        $daftar = [
            ['Meja Guru', 'Perabot', 'Meja', false, 25],
            ['Kursi Guru', 'Perabot', 'Kursi', false, 25],
            ['Rak Buku Kayu', 'Perabot', 'Rak', false, 8],
            ['Lemari Kelas', 'Perabot', 'Lemari', false, 12],
            ['Laptop Guru', 'Elektronik', 'Laptop', true, 10],
            ['Router WiFi', 'Elektronik', 'Perangkat Jaringan', false, 4],
            ['Pengeras Suara', 'Elektronik', 'Elektronik Lainnya', true, 6],
            ['Peta Indonesia', 'Alat Pembelajaran', 'Alat Peraga', true, 9],
            ['Globe', 'Alat Pembelajaran', 'Alat Peraga', true, 7],
            ['Penggaris Papan Tulis', 'Alat Pembelajaran', 'Alat Tulis', true, 15],
            ['Net Voli', 'Alat Olahraga', 'Alat Olahraga Lainnya', true, 4],
            ['Bola Sepak', 'Alat Olahraga', 'Bola', true, 10],
            ['Matras Senam', 'Alat Olahraga', 'Alat Senam', true, 12],
            ['Cakram', 'Alat Olahraga', 'Alat Atletik', true, 6],
            ['Buku Paket IPA', 'Buku dan Perpustakaan', 'Buku Paket', true, 150],
            ['Kamus Bahasa Inggris', 'Buku dan Perpustakaan', 'Buku Referensi', true, 40],
            ['Buku Cerita Nusantara', 'Buku dan Perpustakaan', 'Buku Bacaan', true, 60],
            ['Gelas Ukur', 'Peralatan Laboratorium', 'Alat Ukur', false, 20],
            ['Termometer Lab', 'Peralatan Laboratorium', 'Alat Ukur', true, 15],
            ['Lensa Pembesar', 'Peralatan Laboratorium', 'Alat Optik', true, 18],
            ['Kotak P3K', 'Lainnya', 'Lainnya', false, 5],
        ];

        $n = $this->kurang(Item::class);
        for ($i = 0; $i < $n; $i++) {
            [$nama, $kat, $jenis, $pinjam, $jumlah] = $daftar[$i % count($daftar)];
            $item = Item::create([
                'nama' => $i < count($daftar) ? $nama : $nama . ' ' . ($i + 1),
                'kategori' => $kat, 'jenis' => $jenis, 'boleh_dipinjam' => $pinjam,
                'jumlah' => 0, 'stok_minimum' => 2,
                'kondisi' => ['baik', 'baik', 'baik', 'rusak_ringan', 'rusak_berat'][$i % 5],
                'lokasi' => self::LOKASI[$kat],
                'tanggal_perolehan' => '2024-01-15', 'sumber' => 'Dummy', 'created_by' => $staf->id,
            ]);
            $item->update(['kode' => 'INV-' . str_pad($item->id, 4, '0', STR_PAD_LEFT)]);
            StockMovement::record($item->id, 'masuk', $jumlah, [
                'kategori' => 'saldo_awal', 'tanggal' => '2024-01-15', 'keterangan' => 'Saldo awal (data dummy)',
            ]);

            // Contoh pemeriksaan, seperti pada data awal.
            if ($i % 5 === 0) {
                $item->refresh();
                ItemCheck::create([
                    'item_id' => $item->id, 'tanggal_periksa' => now()->subDays($i + 1)->toDateString(),
                    'jumlah_tercatat' => $item->jumlah, 'jumlah_fisik' => $item->jumlah, 'kondisi' => $item->kondisi,
                    'lokasi_sesuai' => true, 'sesuai' => true,
                    'catatan' => 'Sesuai dengan data (dummy).', 'diperiksa_oleh' => $staf->id,
                ]);
            }
        }
    }

    /** Peminjaman: sedang dipinjam, terlambat, dikembalikan (baik/rusak ringan), dan satu yang hilang. */
    private function peminjaman(User $staf): void
    {
        $barang = Item::where('boleh_dipinjam', true)->where('kondisi', '!=', 'rusak_berat')->orderBy('id')->get();
        if ($barang->isEmpty()) {
            return;
        }
        $peminjam = ['Guru IPA', 'Guru Matematika', 'Guru Bahasa Indonesia', 'Ekstrakurikuler Voli', 'Guru PJOK', 'Wali Kelas VII-A'];
        $keperluan = ['Kegiatan pembelajaran', 'Praktikum', 'Latihan ekstrakurikuler', 'Presentasi', 'Kegiatan kelas'];

        $n = $this->kurang(Loan::class);
        for ($i = 0, $dicoba = 0; $i < $n && $dicoba < 200; $dicoba++) {
            $item = $barang[$dicoba % $barang->count()];
            $jumlah = ($i % 3) + 1;
            if ($item->fresh()->jumlahTersedia() < $jumlah) {
                continue;
            }
            $pinjam = now()->subDays(25 - $i);
            $pola = $i % 5; // 0 aktif, 1 terlambat, 2-3 dikembalikan, 4 dikembalikan rusak ringan
            $rencana = $pola === 0 ? now()->addDays(7 - $i % 5) : $pinjam->copy()->addDays(5);

            $loan = Loan::pinjam($item->id, $jumlah, [
                'peminjam' => $peminjam[$i % count($peminjam)] . ' (Dummy)',
                'keperluan' => $keperluan[$i % count($keperluan)],
                'tanggal_pinjam' => $pinjam->toDateString(),
                'tanggal_kembali_rencana' => $rencana->toDateString(),
                'dicatat_oleh' => $staf->id,
            ]);

            if ($pola >= 2) {
                $hilang = $i === 14; // satu peminjaman hilang sebagai contoh
                Loan::selesaikan($loan->id, $hilang, [
                    'tanggal_kembali' => $pinjam->copy()->addDays(4)->toDateString(),
                    'kondisi_kembali' => $pola === 4 ? 'rusak_ringan' : 'baik',
                    'catatan_kembali' => $hilang ? 'Tidak ditemukan setelah dicari (dummy).' : 'Dikembalikan (dummy).',
                    'dikembalikan_oleh' => $staf->id,
                ]);
            }
            $i++;
        }
    }

    private function pengadaan(User $staf, User $pks, User $kepsek): void
    {
        // pengaju, barang, jumlah, kategori, jenis (dipakai bila barang sudah diterima)
        $daftar = [
            ['Guru IPA', 'Tabung Reaksi', 30, 'Peralatan Laboratorium', 'Peralatan Laboratorium Lainnya'],
            ['Guru TIK', 'Mouse Komputer', 20, 'Elektronik', 'Elektronik Lainnya'],
            ['Guru Olahraga', 'Raket Bulu Tangkis', 8, 'Alat Olahraga', 'Alat Olahraga Lainnya'],
            ['Perpustakaan', 'Buku Paket Bahasa Indonesia', 100, 'Buku dan Perpustakaan', 'Buku Paket'],
            ['Staf Tata Usaha', 'Kertas HVS', 10, 'Lainnya', 'Lainnya'],
            ['Wali Kelas VII-A', 'Spidol Papan Tulis', 24, 'Alat Pembelajaran', 'Alat Tulis'],
        ];
        $status = ['diajukan', 'diverifikasi', 'disetujui', 'ditolak'];

        for ($i = 0, $n = $this->kurang(ProcurementRequest::class); $i < $n; $i++) {
            [$pengaju, $nama, $jumlah, $kategori, $jenis] = $daftar[$i % count($daftar)];
            $diterima = $i < 4; // empat pengajuan pertama sudah diterima dan masuk inventaris
            $s = $diterima ? 'disetujui' : $status[$i % 4];
            $tanggal = now()->subDays($i + 5);
            $data = [
                'pengaju' => $pengaju, 'nama_barang' => $nama, 'jumlah' => $jumlah,
                'alasan' => 'Kebutuhan kegiatan sekolah (data dummy).',
                'status' => $s, 'dicatat_oleh' => $staf->id,
            ];
            if ($s !== 'diajukan') {
                $data += [
                    'diverifikasi_oleh' => $pks->id, 'diverifikasi_at' => $tanggal->copy()->addDay(),
                    'catatan_verifikasi' => $s === 'ditolak' ? 'Anggaran belum tersedia.' : 'Sesuai kebutuhan.',
                ];
            }
            if ($s === 'disetujui') {
                $data += ['disetujui_oleh' => $kepsek->id, 'disetujui_at' => $tanggal->copy()->addDays(2), 'catatan_persetujuan' => 'Disetujui.'];
            }
            $p = ProcurementRequest::create($data);
            $p->update(['kode' => 'PGD/' . now()->year . '/' . str_pad($p->id, 4, '0', STR_PAD_LEFT)]);

            if (! $diterima || Item::count() >= self::TARGET) {
                continue;
            }
            $diterimaPada = $tanggal->copy()->addDays(3)->toDateString();
            $item = Item::create([
                'nama' => $nama, 'kategori' => $kategori, 'jenis' => $jenis, 'boleh_dipinjam' => false,
                'jumlah' => 0, 'stok_minimum' => 2, 'kondisi' => 'baik', 'lokasi' => self::LOKASI[$kategori],
                'tanggal_perolehan' => $diterimaPada, 'sumber' => 'Pengadaan ' . $p->kode, 'created_by' => $staf->id,
            ]);
            $item->update(['kode' => 'INV-' . str_pad($item->id, 4, '0', STR_PAD_LEFT)]);
            StockMovement::record($item->id, 'masuk', $jumlah, [
                'kategori' => 'pengadaan', 'tanggal' => $diterimaPada, 'pihak' => $pengaju,
                'keterangan' => 'Barang diterima dari pengadaan ' . $p->kode, 'procurement_request_id' => $p->id,
            ]);
            $p->update(['status' => 'diterima', 'item_id' => $item->id]);
        }
    }

    private function siswa(User $staf): void
    {
        $mapel = Subject::where('aktif', true)->orderBy('urutan')->get();
        // [tahun masuk, status, jumlah semester terisi]
        $angkatan = [[2023, 'lulus', 6], [2024, 'aktif', 4], [2025, 'aktif', 2], [2026, 'aktif', 0]];

        for ($i = 0, $n = $this->kurang(Student::class); $i < $n; $i++) {
            [$tahun, $status, $terisi] = $angkatan[$i % 4];
            // Nomor urut NIS dan nama melanjutkan data yang sudah ada.
            $no = Student::count() + 1;
            $awalan = sprintf('%02d%02d07', $tahun % 100, ($tahun + 1) % 100);
            $urut = (int) substr((string) Student::where('nis', 'like', $awalan . '%')->max('nis'), 6);
            $nis = $awalan . sprintf('%03d', $urut + 1);

            $siswa = Student::create([
                'nis' => $nis,
                'nama_lengkap' => 'Peserta Didik Contoh ' . str_pad($no, 2, '0', STR_PAD_LEFT) . ' (Dummy)',
                'jenis_kelamin' => $no % 2 === 0 ? 'P' : 'L',
                'tempat_lahir' => 'Cianjur',
                'tanggal_lahir' => ($tahun - 12) . '-0' . (($no % 9) + 1) . '-1' . ($no % 9),
                'agama' => 'Islam',
                'alamat' => 'Alamat contoh (dummy)',
                'nama_ayah' => 'Ayah Contoh ' . $no,
                'nama_ibu' => 'Ibu Contoh ' . $no,
                'asal_sekolah' => 'SD Contoh',
                'tahun_masuk' => $tahun,
                'tanggal_masuk' => $tahun . '-07-15',
                'status' => $status,
                'tanggal_status' => $status === 'lulus' ? ($tahun + 3) . '-06-20' : null,
                'created_by' => $staf->id,
            ]);

            for ($sem = 1; $sem <= $terisi; $sem++) {
                $awal = $tahun + intdiv($sem - 1, 2);
                $semester = StudentSemester::create([
                    'student_id' => $siswa->id, 'semester' => $sem,
                    'kelas' => Student::tingkatKelas($sem) . '-' . ($no % 2 === 0 ? 'B' : 'A'),
                    'tahun_ajaran' => $awal . '/' . ($awal + 1),
                ]);
                foreach ($mapel as $k => $m) {
                    StudentGrade::create([
                        'student_semester_id' => $semester->id, 'subject_id' => $m->id,
                        'nilai' => 70 + (($no * 7 + $k * 3 + $sem * 5) % 25),
                    ]);
                }
            }
        }
    }
}
