<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\KalenderKegiatan;
use App\Models\Kegiatan;
use App\Models\KeputusanPengasuh;
use App\Models\Pelanggaran;
use App\Models\PelanggaranMaster;
use App\Models\Perizinan;
use App\Models\Perpulangan;
use App\Models\Santri;
use App\Models\TabunganTx;
use App\Models\User;
use App\Models\WalisantriAccessLog;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 9 Kegiatan Harian
        $kegiatanRows = [
            ['id' => 'subuh', 'nama' => 'Jamaah Subuh', 'short_nama' => 'Subuh', 'waktu' => '04:30:00', 'metode' => 'scan', 'urutan' => 1],
            ['id' => 'dhuha', 'nama' => 'Sholat Dhuha', 'short_nama' => 'Dhuha', 'waktu' => '07:15:00', 'metode' => 'scan', 'urutan' => 2],
            ['id' => 'pulang_sekolah', 'nama' => 'Pulang sekolah / masuk pondok', 'short_nama' => 'Masuk Pondok', 'waktu' => '12:15:00', 'metode' => 'scan', 'urutan' => 3],
            ['id' => 'dhuhur', 'nama' => 'Jamaah Dhuhur', 'short_nama' => 'Dhuhur', 'waktu' => '12:30:00', 'metode' => 'scan', 'urutan' => 4],
            ['id' => 'asar', 'nama' => 'Jamaah Asar', 'short_nama' => 'Asar', 'waktu' => '15:15:00', 'metode' => 'scan', 'urutan' => 5],
            ['id' => 'magrib', 'nama' => 'Jamaah Magrib', 'short_nama' => 'Magrib', 'waktu' => '17:55:00', 'metode' => 'scan', 'urutan' => 6],
            ['id' => 'wethon', 'nama' => 'Ngaji wethon setelah Magrib', 'short_nama' => 'Wethon', 'waktu' => '18:30:00', 'metode' => 'scan', 'urutan' => 7],
            ['id' => 'isya', 'nama' => 'Jamaah Isya', 'short_nama' => 'Isya', 'waktu' => '19:15:00', 'metode' => 'scan', 'urutan' => 8],
            ['id' => 'diniyah', 'nama' => 'Diniyah', 'short_nama' => 'Diniyah', 'waktu' => '19:45:00', 'metode' => 'manual', 'urutan' => 9],
        ];
        foreach ($kegiatanRows as $row) {
            Kegiatan::updateOrCreate(['id' => $row['id']], $row);
        }

        // 2. 12 Master Pelanggaran
        $pelanggaranMaster = [
            ['id' => 'pel-r1', 'nama' => 'Terlambat jamaah/kegiatan', 'kategori' => 'Pelanggaran kegiatan', 'tingkat' => 'Ringan', 'poin' => 2],
            ['id' => 'pel-r2', 'nama' => 'Tidak berpakaian sesuai aturan', 'kategori' => 'Tata tertib pondok', 'tingkat' => 'Ringan', 'poin' => 3],
            ['id' => 'pel-r3', 'nama' => 'Tidak piket', 'kategori' => 'Tata tertib pondok', 'tingkat' => 'Ringan', 'poin' => 3],
            ['id' => 'pel-r4', 'nama' => 'Alpha jamaah per waktu', 'kategori' => 'Pelanggaran kegiatan', 'tingkat' => 'Ringan', 'poin' => 5],
            ['id' => 'pel-s1', 'nama' => 'Alpha ngaji/Diniyah', 'kategori' => 'Pelanggaran kegiatan', 'tingkat' => 'Sedang', 'poin' => 10],
            ['id' => 'pel-s2', 'nama' => 'Terlambat kembali perpulangan', 'kategori' => 'Tata tertib pondok', 'tingkat' => 'Sedang', 'poin' => 15],
            ['id' => 'pel-s3', 'nama' => 'Membawa HP/barang terlarang', 'kategori' => 'Tata tertib pondok', 'tingkat' => 'Sedang', 'poin' => 20],
            ['id' => 'pel-s4', 'nama' => 'Keluar pondok tanpa izin', 'kategori' => 'Tata tertib pondok', 'tingkat' => 'Sedang', 'poin' => 25],
            ['id' => 'pel-b1', 'nama' => 'Merokok', 'kategori' => 'Tata tertib pondok', 'tingkat' => 'Berat', 'poin' => 30],
            ['id' => 'pel-b2', 'nama' => 'Berkelahi/merundung', 'kategori' => 'Tata tertib pondok', 'tingkat' => 'Berat', 'poin' => 50],
            ['id' => 'pel-b3', 'nama' => 'Mencuri', 'kategori' => 'Tata tertib pondok', 'tingkat' => 'Berat', 'poin' => 75],
            ['id' => 'pel-b4', 'nama' => 'Narkoba/miras/asusila', 'kategori' => 'Tata tertib pondok', 'tingkat' => 'Berat', 'poin' => 100],
        ];
        foreach ($pelanggaranMaster as $row) {
            PelanggaranMaster::updateOrCreate(['id' => $row['id']], $row);
        }

        // 3. Data Santri Putra & Putri
        $santriRows = [
            ['id' => 1, 'kode_kartu' => 'AR-PA-0001-44', 'nama' => 'Aditia Mucharom', 'gender' => 'putra', 'jenjang' => 'Tsanawiyah', 'kelas_diniyah' => '2B', 'is_tahfidz' => false, 'tahfidz_group' => null, 'kamar' => '102', 'tanggal_lahir' => '2010-10-10', 'desa' => 'Menongo', 'kecamatan' => 'Sukodadi', 'nama_wali' => 'Bpk. Mucharom', 'telepon_wali' => '0812-3450-0001', 'akun_walisantri' => 'wali.aditia', 'kategori' => 'Reguler', 'status' => 'Aktif', 'tahun_masuk' => '2024'],
            ['id' => 3, 'kode_kartu' => 'AR-PA-0003-28', 'nama' => 'Ahmad Fauzi', 'gender' => 'putra', 'jenjang' => 'Ibtidaiyah', 'kelas_diniyah' => '1B', 'is_tahfidz' => false, 'tahfidz_group' => null, 'kamar' => '105', 'tanggal_lahir' => '2012-02-14', 'desa' => 'Balerejo', 'kecamatan' => 'Kebonsari', 'nama_wali' => 'Bpk. Slamet Riyadi', 'telepon_wali' => '0813-4560-0002', 'akun_walisantri' => 'wali.fauzi', 'kategori' => 'Reguler', 'status' => 'Aktif', 'tahun_masuk' => '2025'],
            ['id' => 6, 'kode_kartu' => 'AR-PA-0006-49', 'nama' => 'Muhammad Rizky', 'gender' => 'putra', 'jenjang' => 'Tsanawiyah', 'kelas_diniyah' => '3B', 'is_tahfidz' => true, 'tahfidz_group' => 'MTs', 'kamar' => '108', 'tanggal_lahir' => '2010-08-05', 'desa' => 'Tulung', 'kecamatan' => 'Sampung', 'nama_wali' => 'Ibu Siti Aminah', 'telepon_wali' => '0856-7890-0003', 'akun_walisantri' => 'wali.rizky', 'kategori' => 'Reguler', 'status' => 'Aktif', 'tahun_masuk' => '2023'],
            ['id' => 8, 'kode_kartu' => 'AR-PA-0008-33', 'nama' => 'Zidan Al-Farabi', 'gender' => 'putra', 'jenjang' => 'Aliyah', 'kelas_diniyah' => '5B', 'is_tahfidz' => true, 'tahfidz_group' => 'MA', 'kamar' => '301', 'tanggal_lahir' => '2008-06-18', 'desa' => 'Sidomulyo', 'kecamatan' => 'Kradenan', 'nama_wali' => 'Bpk. H. Abdul Karim', 'telepon_wali' => '0821-2340-0004', 'akun_walisantri' => 'wali.zidan', 'kategori' => 'Khodam', 'status' => 'Aktif', 'tahun_masuk' => '2022'],
            ['id' => 11, 'kode_kartu' => 'AR-PA-0011-54', 'nama' => 'M. Rizal Maulana', 'gender' => 'putra', 'jenjang' => 'Aliyah', 'kelas_diniyah' => '4A', 'is_tahfidz' => false, 'tahfidz_group' => null, 'kamar' => '302', 'tanggal_lahir' => '2009-01-22', 'desa' => 'Sumberagung', 'kecamatan' => 'Dander', 'nama_wali' => 'Bpk. Nur Hadi', 'telepon_wali' => '0812-8871-0011', 'akun_walisantri' => 'wali.rizal', 'kategori' => 'Reguler', 'status' => 'Aktif', 'tahun_masuk' => '2023'],
            ['id' => 12, 'kode_kartu' => 'AR-PA-0012-91', 'nama' => 'Bagus Prasetyo', 'gender' => 'putra', 'jenjang' => 'Tsanawiyah', 'kelas_diniyah' => '1A', 'is_tahfidz' => false, 'tahfidz_group' => null, 'kamar' => '101', 'tanggal_lahir' => '2011-11-04', 'desa' => 'Ngumpakdalem', 'kecamatan' => 'Dander', 'nama_wali' => 'Bpk. Sutrisno', 'telepon_wali' => '0813-9902-0012', 'akun_walisantri' => 'wali.bagus', 'kategori' => 'Reguler', 'status' => 'Aktif', 'tahun_masuk' => '2026'],
            ['id' => 18, 'kode_kartu' => 'AR-PA-0018-43', 'nama' => 'Ilham Saputra', 'gender' => 'putra', 'jenjang' => 'Tahfidz', 'kelas_diniyah' => 'Tahfidz', 'is_tahfidz' => true, 'tahfidz_group' => 'Lulus', 'kamar' => '201', 'tanggal_lahir' => '2006-03-11', 'desa' => 'Sumberejo', 'kecamatan' => 'Sumberejo', 'nama_wali' => 'Bpk. Wahyudi', 'telepon_wali' => '0815-6678-0018', 'akun_walisantri' => 'wali.ilham', 'kategori' => 'Khodam', 'status' => 'Alumni', 'tahun_masuk' => '2020'],
            ['id' => 101, 'kode_kartu' => 'AR-PI-0101-66', 'nama' => 'Siti Nurhayati', 'gender' => 'putri', 'jenjang' => 'Tsanawiyah', 'kelas_diniyah' => '2A', 'is_tahfidz' => true, 'tahfidz_group' => 'MTs', 'kamar' => 'A-03', 'tanggal_lahir' => '2011-04-12', 'desa' => 'Balerejo', 'kecamatan' => 'Kebonsari', 'nama_wali' => 'Ibu Aminah', 'telepon_wali' => '0812-7700-0101', 'akun_walisantri' => 'wali.siti', 'kategori' => 'Reguler', 'status' => 'Aktif', 'tahun_masuk' => '2024'],
            ['id' => 102, 'kode_kartu' => 'AR-PI-0102-13', 'nama' => 'Dewi Anggraini', 'gender' => 'putri', 'jenjang' => 'Aliyah', 'kelas_diniyah' => '5A', 'is_tahfidz' => false, 'tahfidz_group' => null, 'kamar' => 'B-02', 'tanggal_lahir' => '2008-07-23', 'desa' => 'Pacul', 'kecamatan' => 'Bojonegoro', 'nama_wali' => 'Bpk. Suparman', 'telepon_wali' => '0813-7700-0102', 'akun_walisantri' => 'wali.dewi', 'kategori' => 'Reguler', 'status' => 'Aktif', 'tahun_masuk' => '2022'],
            ['id' => 103, 'kode_kartu' => 'AR-PI-0103-50', 'nama' => 'Aisyah Rahmawati', 'gender' => 'putri', 'jenjang' => 'Tsanawiyah', 'kelas_diniyah' => '3A', 'is_tahfidz' => true, 'tahfidz_group' => 'MTs', 'kamar' => 'A-01', 'tanggal_lahir' => '2010-02-09', 'desa' => 'Jampet', 'kecamatan' => 'Ngasem', 'nama_wali' => 'Bpk. H. Ridwan', 'telepon_wali' => '0856-7700-0103', 'akun_walisantri' => 'wali.aisyah', 'kategori' => 'Reguler', 'status' => 'Aktif', 'tahun_masuk' => '2023'],
            ['id' => 104, 'kode_kartu' => 'AR-PI-0104-87', 'nama' => 'Fatimah Az-Zahra', 'gender' => 'putri', 'jenjang' => 'Aliyah', 'kelas_diniyah' => '6B', 'is_tahfidz' => true, 'tahfidz_group' => 'MA', 'kamar' => 'B-05', 'tanggal_lahir' => '2007-11-15', 'desa' => 'Baureno', 'kecamatan' => 'Baureno', 'nama_wali' => 'Ibu Khodijah', 'telepon_wali' => '0821-7700-0104', 'akun_walisantri' => 'wali.fatimah', 'kategori' => 'Khodam', 'status' => 'Aktif', 'tahun_masuk' => '2021'],
            ['id' => 105, 'kode_kartu' => 'AR-PI-0105-34', 'nama' => 'Nabila Putri Salsabila', 'gender' => 'putri', 'jenjang' => 'Ibtidaiyah', 'kelas_diniyah' => '1A', 'is_tahfidz' => false, 'tahfidz_group' => null, 'kamar' => 'C-01', 'tanggal_lahir' => '2012-06-30', 'desa' => 'Kapas', 'kecamatan' => 'Kapas', 'nama_wali' => 'Bpk. Eko Santoso', 'telepon_wali' => '0852-7700-0105', 'akun_walisantri' => 'wali.nabila', 'kategori' => 'Reguler', 'status' => 'Aktif', 'tahun_masuk' => '2026'],
        ];
        foreach ($santriRows as $row) {
            Santri::updateOrCreate(['id' => $row['id']], $row);
        }

        // 4. Akun Demo 5 Peran (GANTI PASSWORD SEBELUM PRODUKSI via .env / manajemen user!)
        $defaultPassword = env('SEED_DEFAULT_PASSWORD') ?: (app()->environment('local', 'testing') ? 'sipar12345' : null);
        if (! $defaultPassword) {
            throw new \RuntimeException('Isi SEED_DEFAULT_PASSWORD di .env sebelum menjalankan seeder di server.');
        }
        $users = [
            ['username' => 'putra1', 'name' => 'Pengurus Putra 1', 'role' => 'pengurus_putra_1', 'gender_scope' => 'putra', 'can_edit_calendar' => true, 'child_santri_id' => null],
            ['username' => 'putra2', 'name' => 'Pengurus Putra 2', 'role' => 'pengurus_putra_2', 'gender_scope' => 'putra', 'can_edit_calendar' => false, 'child_santri_id' => null],
            ['username' => 'putri1', 'name' => 'Pengurus Putri 1', 'role' => 'pengurus_putri_1', 'gender_scope' => 'putri', 'can_edit_calendar' => false, 'child_santri_id' => null],
            ['username' => 'pengasuh', 'name' => 'Pengasuh Pondok', 'role' => 'pengasuh', 'gender_scope' => 'all', 'can_edit_calendar' => false, 'child_santri_id' => null],
            ['username' => 'wali.siti', 'name' => 'Ibu Aminah (Wali Siti)', 'role' => 'walisantri', 'gender_scope' => 'child', 'can_edit_calendar' => false, 'child_santri_id' => 101],
        ];
        foreach ($users as $u) {
            User::updateOrCreate(
                ['username' => $u['username']],
                array_merge($u, ['password' => Hash::make($defaultPassword)])
            );
        }

        $today = Carbon::today()->toDateString();

        // 5. Kalender Kegiatan contoh
        KalenderKegiatan::updateOrCreate(
            ['tanggal' => $today],
            ['status' => 'Biasa', 'keterangan' => 'Kegiatan harian pondok berjalan normal.', 'diubah_oleh' => 'Pengurus Putra 1']
        );
        KalenderKegiatan::updateOrCreate(
            ['tanggal' => Carbon::today()->addDays(2)->toDateString()],
            ['status' => 'Ujian', 'keterangan' => 'Ujian tengah semester Diniyah.', 'diubah_oleh' => 'Pengurus Putra 1']
        );
        KalenderKegiatan::updateOrCreate(
            ['tanggal' => Carbon::today()->addDays(5)->toDateString()],
            ['status' => 'Libur', 'keterangan' => 'Libur akhir pekan / kunjungan wali.', 'diubah_oleh' => 'Pengurus Putra 1']
        );

        // 6. Contoh Absensi hari ini
        $sampleAbsensi = [
            ['santri_id' => 1, 'kegiatan_id' => 'subuh', 'status' => 'Hadir', 'waktu_scan' => '04:34:00', 'metode' => 'scan', 'dicatat_oleh' => 'Pengurus Putra 1'],
            ['santri_id' => 3, 'kegiatan_id' => 'subuh', 'status' => 'Hadir', 'waktu_scan' => '04:36:00', 'metode' => 'scan', 'dicatat_oleh' => 'Pengurus Putra 1'],
            ['santri_id' => 6, 'kegiatan_id' => 'subuh', 'status' => 'Sakit', 'waktu_scan' => null, 'metode' => 'izin', 'dicatat_oleh' => 'Pengurus Putra 1'],
            ['santri_id' => 8, 'kegiatan_id' => 'subuh', 'status' => 'Hadir', 'waktu_scan' => '04:32:00', 'metode' => 'scan', 'dicatat_oleh' => 'Pengurus Putra 1'],
            ['santri_id' => 12, 'kegiatan_id' => 'subuh', 'status' => 'Alpha', 'waktu_scan' => null, 'metode' => 'sistem', 'dicatat_oleh' => 'Pengurus Putra 1'],
            ['santri_id' => 101, 'kegiatan_id' => 'subuh', 'status' => 'Hadir', 'waktu_scan' => '04:33:00', 'metode' => 'scan', 'dicatat_oleh' => 'Pengurus Putri 1'],
            ['santri_id' => 102, 'kegiatan_id' => 'subuh', 'status' => 'Izin', 'waktu_scan' => null, 'metode' => 'izin', 'dicatat_oleh' => 'Pengurus Putri 1'],
            ['santri_id' => 103, 'kegiatan_id' => 'subuh', 'status' => 'Hadir', 'waktu_scan' => '04:35:00', 'metode' => 'scan', 'dicatat_oleh' => 'Pengurus Putri 1'],
        ];
        foreach ($sampleAbsensi as $a) {
            Absensi::updateOrCreate(
                ['santri_id' => $a['santri_id'], 'tanggal' => $today, 'kegiatan_id' => $a['kegiatan_id']],
                $a
            );
        }

        // 7. Contoh Perizinan
        Perizinan::firstOrCreate(
            ['santri_id' => 6, 'tanggal' => $today, 'kegiatan_id' => 'subuh'],
            ['status' => 'Sakit', 'keterangan' => 'Istirahat di UKP karena demam ringan.', 'diinput_oleh' => 'Pengurus Putra 1']
        );
        Perizinan::firstOrCreate(
            ['santri_id' => 102, 'tanggal' => $today, 'kegiatan_id' => 'subuh'],
            ['status' => 'Izin', 'keterangan' => 'Keperluan administrasi madrasah.', 'diinput_oleh' => 'Pengurus Putri 1']
        );

        // 8. Contoh Perpulangan
        Perpulangan::firstOrCreate(
            ['santri_id' => 11, 'tanggal_pulang' => Carbon::today()->subDays(2)->toDateString()],
            [
                'rencana_kembali' => Carbon::today()->addDay()->toDateString(),
                'keperluan' => 'Menghadiri walimah keluarga di Bojonegoro.',
                'status' => 'Sedang pulang',
                'sudah_sowan' => true,
                'diinput_oleh' => 'Pengurus Putra 1',
            ]
        );

        // 9. Contoh Pelanggaran
        Pelanggaran::firstOrCreate(
            ['santri_id' => 12, 'tanggal' => $today, 'master_id' => 'pel-r4'],
            [
                'kegiatan_id' => 'subuh',
                'kategori' => 'Pelanggaran kegiatan',
                'jenis' => 'Alpha jamaah per waktu',
                'tingkat' => 'Ringan',
                'poin' => 5,
                'catatan' => 'Tidak hadir saat absen jamaah subuh.',
                'pencatat' => 'Pengurus Putra 1',
                'tahun_ajaran' => '2026/2027',
            ]
        );
        Pelanggaran::firstOrCreate(
            ['santri_id' => 11, 'tanggal' => Carbon::today()->subDays(4)->toDateString(), 'master_id' => 'pel-b4'],
            [
                'kegiatan_id' => null,
                'kategori' => 'Tata tertib pondok',
                'jenis' => 'Narkoba/miras/asusila',
                'tingkat' => 'Berat',
                'poin' => 100,
                'catatan' => 'Eskalasi otomatis 100 poin ke panel Pengasuh (contoh data demo).',
                'pencatat' => 'Pengurus Putra 1',
                'tahun_ajaran' => '2026/2027',
            ]
        );

        // 10. Contoh Tabungan
        TabunganTx::firstOrCreate(
            ['santri_id' => 1, 'tanggal' => Carbon::today()->subDays(5)->toDateString(), 'jenis' => 'Setor', 'jumlah' => 250000],
            ['saldo_setelahnya' => 250000, 'catatan' => 'Titipan bulanan wali santri.', 'diinput_oleh' => 'Pengurus Putra 1']
        );
        TabunganTx::firstOrCreate(
            ['santri_id' => 101, 'tanggal' => Carbon::today()->subDays(3)->toDateString(), 'jenis' => 'Setor', 'jumlah' => 300000],
            ['saldo_setelahnya' => 300000, 'catatan' => 'Setoran awal semester.', 'diinput_oleh' => 'Pengurus Putri 1']
        );
        TabunganTx::firstOrCreate(
            ['santri_id' => 101, 'tanggal' => Carbon::today()->subDay()->toDateString(), 'jenis' => 'Tarik', 'jumlah' => 50000],
            ['saldo_setelahnya' => 250000, 'catatan' => 'Pembelian kitab & alat tulis.', 'diinput_oleh' => 'Pengurus Putri 1']
        );

        // 11. Contoh Keputusan Pengasuh
        KeputusanPengasuh::firstOrCreate(
            ['santri_id' => 11, 'tipe' => 'poin_100'],
            [
                'judul' => 'M. Rizal Maulana (Putra)',
                'subjudul' => 'Akumulasi mencapai 100 poin pelanggaran',
                'status' => 'Menunggu',
                'tanggal' => $today,
            ]
        );
        KeputusanPengasuh::firstOrCreate(
            ['santri_id' => 102, 'tipe' => 'izin_darurat'],
            [
                'judul' => 'Izin pulang darurat, Dewi A.',
                'subjudul' => 'Menunggu persetujuan pengasuh pondok',
                'status' => 'Menunggu',
                'tanggal' => $today,
            ]
        );

        // 12. Contoh log akses Walisantri
        $wali = User::where('username', 'wali.siti')->first();
        if ($wali) {
            for ($i = 0; $i < 6; $i++) {
                WalisantriAccessLog::firstOrCreate([
                    'user_id' => $wali->id,
                    'tanggal' => Carbon::today()->subDays($i)->toDateString(),
                ]);
            }
        }
    }
}
