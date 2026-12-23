<?php

namespace Database\Seeders;

use App\Models\Archive;
use App\Models\Item;
use App\Models\ItemCheck;
use App\Models\ProcurementRequest;
use App\Models\Loan;
use App\Models\StockMovement;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\StudentSemester;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

/**
 * Seluruh data di sini adalah DATA DUMMY untuk pengembangan dan demo.
 * Jangan memasukkan data asli peserta didik tanpa izin tertulis dari sekolah.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $operator = User::create(['name' => 'Operator Sekolah', 'email' => 'operator@sias.test', 'password' => 'password123', 'role' => 'operator']);
        $staf = User::create(['name' => 'Staf Tata Usaha', 'email' => 'staf@sias.test', 'password' => 'password123', 'role' => 'staf']);
        $pks = User::create(['name' => 'PKS Bidang Pengelolaan', 'email' => 'pks@sias.test', 'password' => 'password123', 'role' => 'pks']);
        $kepsek = User::create(['name' => 'Kepala Sekolah', 'email' => 'kepsek@sias.test', 'password' => 'password123', 'role' => 'kepsek']);

        // Agar mutasi stok pada data dummy tercatat atas nama staf.
        Auth::setUser($staf);

        // ---- Arsip (tanpa berkas; berkas diunggah lewat aplikasi)
        $arsip = [
            ['Surat Keputusan Pembagian Tugas Guru', 'kepegawaian', '2026-07-15', null, null, true],
            ['Rekap Nilai Semester Ganjil Kelas VII-A', 'kurikulum_nilai', '2026-01-10', '2025/2026', 'VII-A', false],
            ['Rekap Nilai Semester Ganjil Kelas VIII-B', 'kurikulum_nilai', '2026-01-10', '2025/2026', 'VIII-B', false],
            ['Surat Undangan Rapat Komite Sekolah', 'umum', '2026-08-02', null, null, true],
            ['Daftar Peserta Didik Baru Tahun Ajaran 2026/2027', 'kesiswaan', '2026-07-20', '2026/2027', null, false],
            ['Laporan Penggunaan Dana BOS Triwulan II', 'keuangan', '2026-07-05', null, null, true],
        ];
        foreach ($arsip as $i => [$judul, $kat, $tgl, $ta, $kelas, $penting]) {
            $a = Archive::create([
                'judul' => $judul, 'kategori' => $kat, 'tanggal_dokumen' => $tgl,
                'tahun_ajaran' => $ta, 'kelas' => $kelas, 'is_penting' => $penting,
                'keterangan' => 'Data dummy untuk demo aplikasi.', 'created_by' => $staf->id,
            ]);
            $a->update(['nomor_agenda' => 'AGD/2026/' . str_pad($a->id, 4, '0', STR_PAD_LEFT)]);
        }
        $pertama = Archive::first();
        $pertama->update([
            'disposisi_catatan' => 'Mohon ditindaklanjuti oleh Wakil Kepala Sekolah.',
            'disposisi_oleh' => $kepsek->id,
            'disposisi_at' => now(),
        ]);

        // ---- Inventaris (nama, kategori, jenis, boleh dipinjam, stok awal, stok minimum, kondisi, lokasi)
        $barang = [
            ['Meja Siswa', 'Perabot', 'Meja', false, 120, 10, 'baik', 'Ruang Kelas VII'],
            ['Kursi Siswa', 'Perabot', 'Kursi', false, 118, 10, 'baik', 'Ruang Kelas VII'],
            ['Papan Tulis Putih', 'Perabot', 'Papan Tulis', false, 9, 2, 'baik', 'Ruang Kelas'],
            ['Komputer Desktop', 'Elektronik', 'Komputer', false, 20, 5, 'rusak_ringan', 'Laboratorium Komputer'],
            ['Printer', 'Elektronik', 'Printer', false, 3, 1, 'baik', 'Ruang Tata Usaha'],
            ['Proyektor LCD', 'Elektronik', 'Proyektor', true, 4, 2, 'baik', 'Ruang Guru'],
            ['Bola Voli', 'Alat Olahraga', 'Bola', true, 6, 3, 'baik', 'Gudang Olahraga'],
            ['Mikroskop', 'Peralatan Laboratorium', 'Alat Optik', true, 10, 4, 'rusak_ringan', 'Laboratorium IPA'],
            ['Buku Paket Matematika', 'Buku dan Perpustakaan', 'Buku Paket', true, 200, 50, 'baik', 'Perpustakaan'],
            ['Lemari Arsip', 'Perabot', 'Lemari', false, 5, 1, 'baik', 'Ruang Tata Usaha'],
        ];
        foreach ($barang as [$nama, $kat, $jenis, $pinjam, $jml, $min, $kon, $lok]) {
            $it = Item::create([
                'nama' => $nama, 'kategori' => $kat, 'jenis' => $jenis, 'boleh_dipinjam' => $pinjam,
                'jumlah' => 0, 'stok_minimum' => $min,
                'kondisi' => $kon, 'lokasi' => $lok, 'tanggal_perolehan' => '2024-01-15',
                'sumber' => 'Dummy', 'created_by' => $staf->id,
            ]);
            $it->update(['kode' => 'INV-' . str_pad($it->id, 4, '0', STR_PAD_LEFT)]);
            StockMovement::record($it->id, 'masuk', $jml, [
                'kategori' => 'saldo_awal', 'tanggal' => '2024-01-15',
                'keterangan' => 'Saldo awal (data dummy)',
            ]);
        }

        // Beberapa mutasi contoh: bola voli dihapuskan hingga mencapai stok minimum, buku dihibahkan.
        $bola = Item::where('nama', 'Bola Voli')->first();
        StockMovement::record($bola->id, 'keluar', 3, ['kategori' => 'dihapuskan', 'tanggal' => now()->subDays(12)->toDateString(), 'keterangan' => 'Rusak, dihapuskan (dummy)']);
        $buku = Item::where('nama', 'Buku Paket Matematika')->first();
        StockMovement::record($buku->id, 'masuk', 20, ['kategori' => 'hibah', 'tanggal' => now()->subDays(20)->toDateString(), 'pihak' => 'Alumni (dummy)', 'keterangan' => 'Hibah buku paket']);
        $lemari = Item::where('nama', 'Lemari Arsip')->first();
        StockMovement::record($lemari->id, 'keluar', 1, ['kategori' => 'dihapuskan', 'tanggal' => now()->subDays(5)->toDateString(), 'keterangan' => 'Rusak berat, dihapuskan (dummy)']);
        $komputer = Item::where('nama', 'Komputer Desktop')->first();
        ItemCheck::create([
            'item_id' => $komputer->id, 'tanggal_periksa' => now()->subDays(10)->toDateString(),
            'jumlah_tercatat' => 20, 'jumlah_fisik' => 18, 'kondisi' => 'rusak_ringan',
            'lokasi_sesuai' => true, 'sesuai' => false,
            'catatan' => 'Dua unit tidak ditemukan di laboratorium (data dummy).', 'diperiksa_oleh' => $staf->id,
        ]);

        // ---- Peminjaman (satu terlambat, satu masih berjalan, satu sudah dikembalikan). Data dummy.
        $pinjam = [
            ['Proyektor LCD', 'Guru IPS (dummy)', 'Presentasi pembelajaran', 1, 9, 6, null],
            ['Bola Voli', 'Ekstrakurikuler Voli (dummy)', 'Latihan rutin', 2, 2, -3, null],
            ['Mikroskop', 'Guru IPA (dummy)', 'Praktikum pengamatan sel', 4, 14, 10, 10],
        ];
        foreach ($pinjam as [$namaBarang, $peminjam, $perlu, $jml, $hariPinjam, $hariRencana, $hariKembali]) {
            $brg = Item::where('nama', $namaBarang)->first();
            $l = Loan::create([
                'item_id' => $brg->id, 'peminjam' => $peminjam, 'keperluan' => $perlu, 'jumlah' => $jml,
                'tanggal_pinjam' => now()->subDays($hariPinjam)->toDateString(),
                'tanggal_rencana_kembali' => now()->subDays($hariRencana)->toDateString(),
                'status' => $hariKembali === null ? 'dipinjam' : 'dikembalikan',
                'tanggal_kembali' => $hariKembali === null ? null : now()->subDays($hariKembali)->toDateString(),
                'kondisi_kembali' => $hariKembali === null ? null : 'baik',
                'dicatat_oleh' => $staf->id,
                'diterima_oleh' => $hariKembali === null ? null : $staf->id,
            ]);
            $l->update(['kode' => 'PJM/' . now()->format('Y') . '/' . str_pad($l->id, 4, '0', STR_PAD_LEFT)]);
        }

        // ---- Pengadaan (satu per status)
        $pengajuan = [
            ['Ibu Guru IPA', 'Mikroskop', 5, 'Mikroskop lama banyak yang rusak.', 'diajukan'],
            ['Guru TIK', 'Keyboard', 10, 'Pengganti keyboard laboratorium yang rusak.', 'diverifikasi'],
            ['Guru Olahraga', 'Bola Basket', 4, 'Kebutuhan latihan ekstrakurikuler.', 'disetujui'],
            ['Perpustakaan', 'Rak Buku', 2, 'Koleksi buku bertambah.', 'ditolak'],
        ];
        foreach ($pengajuan as $no => [$pengaju, $nama, $jml, $alasan, $status]) {
            $p = ProcurementRequest::create([
                'pengaju' => $pengaju, 'nama_barang' => $nama, 'jumlah' => $jml, 'alasan' => $alasan,
                'bukti_link' => 'https://drive.google.com/file/d/contoh-bukti-' . ($no + 1) . '/view?usp=sharing', // tautan contoh (dummy)
                'status' => $status, 'dicatat_oleh' => $staf->id,
            ]);
            $p->update(['kode' => 'PGD/2026/' . str_pad($p->id, 4, '0', STR_PAD_LEFT)]);
            if (in_array($status, ['diverifikasi', 'disetujui'], true)) {
                $p->update(['diverifikasi_oleh' => $pks->id, 'diverifikasi_at' => now()->subDays(3), 'catatan_verifikasi' => 'Sesuai kebutuhan.']);
            }
            if ($status === 'disetujui') {
                $p->update(['disetujui_oleh' => $kepsek->id, 'disetujui_at' => now()->subDay(), 'catatan_persetujuan' => 'Disetujui.']);
            }
            if ($status === 'ditolak') {
                $p->update(['diverifikasi_oleh' => $pks->id, 'diverifikasi_at' => now()->subDays(2), 'catatan_verifikasi' => 'Anggaran belum tersedia, ajukan kembali semester depan.']);
            }
        }

        // ---- Buku induk (SEMUA DATA DUMMY; nama sengaja dibuat jelas fiktif)
        $mapel = [
            ['PAI', 'Pendidikan Agama dan Budi Pekerti'], ['PKN', 'Pendidikan Kewarganegaraan (PKn)'],
            ['BIND', 'Bahasa Indonesia'], ['BING', 'Bahasa Inggris'], ['MTK', 'Matematika'],
            ['IPA', 'Ilmu Pengetahuan Alam'], ['IPS', 'Ilmu Pengetahuan Sosial'], ['SENBUD', 'Seni dan Budaya'],
            ['PJOK', 'Pendidikan Jasmani, Olahraga, dan Kesehatan'], ['TIK', 'Teknologi Informasi dan Komunikasi'],
        ];
        $daftarMapel = [];
        foreach ($mapel as $i => [$kode, $nama]) {
            $daftarMapel[] = Subject::create(['kode' => $kode, 'nama' => $nama, 'urutan' => $i + 1, 'aktif' => true]);
        }

        // [angkatan, status, jumlah semester terisi]
        $profil = [
            [2023, 'lulus', 6], [2023, 'lulus', 6],
            [2024, 'aktif', 4], [2024, 'aktif', 4], [2024, 'aktif', 3],
            [2025, 'aktif', 2], [2025, 'aktif', 2],
            [2026, 'aktif', 0],
        ];
        $urutNis = [];
        foreach ($profil as $n => [$angkatan, $status, $terisi]) {
            $no = $n + 1;
            $urutNis[$angkatan] = ($urutNis[$angkatan] ?? 0) + 1;
            $siswa = Student::create([
                // Format NIS: tahun ajaran (TTTT) + kelas masuk (07) + nomor urut (NNN), mis. 232407001
                'nis' => sprintf('%02d%02d07%03d', $angkatan % 100, ($angkatan + 1) % 100, $urutNis[$angkatan]),
                'nama_lengkap' => 'Peserta Didik Contoh ' . str_pad($no, 2, '0', STR_PAD_LEFT) . ' (Dummy)',
                'jenis_kelamin' => $no % 2 === 0 ? 'P' : 'L',
                'tempat_lahir' => 'Cianjur',
                'tanggal_lahir' => ($angkatan - 12) . '-0' . (($no % 9) + 1) . '-1' . ($no % 9),
                'agama' => 'Islam',
                'alamat' => 'Alamat contoh (dummy)',
                'nama_ayah' => 'Ayah Contoh ' . $no,
                'nama_ibu' => 'Ibu Contoh ' . $no,
                'asal_sekolah' => 'SD Contoh',
                'tahun_masuk' => $angkatan,
                'tanggal_masuk' => $angkatan . '-07-15',
                'status' => $status,
                'tanggal_status' => $status === 'lulus' ? ($angkatan + 3) . '-06-20' : null,
                'created_by' => $staf->id,
            ]);

            for ($sem = 1; $sem <= $terisi; $sem++) {
                $awal = $angkatan + intdiv($sem - 1, 2);
                $semester = StudentSemester::create([
                    'student_id' => $siswa->id,
                    'semester' => $sem,
                    'kelas' => Student::tingkatKelas($sem) . '-' . ($no % 2 === 0 ? 'B' : 'A'),
                    'tahun_ajaran' => $awal . '/' . ($awal + 1),
                ]);
                foreach ($daftarMapel as $k => $sub) {
                    StudentGrade::create([
                        'student_semester_id' => $semester->id,
                        'subject_id' => $sub->id,
                        'nilai' => 70 + (($no * 7 + $k * 3 + $sem * 5) % 25),
                    ]);
                }
            }
        }
    }
}
