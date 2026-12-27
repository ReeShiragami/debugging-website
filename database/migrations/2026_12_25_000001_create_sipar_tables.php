<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role', [
                'pengasuh',
                'pengurus_putra_1',
                'pengurus_putra_2',
                'pengurus_putri_1',
                'walisantri',
            ]);
            $table->enum('gender_scope', ['all', 'putra', 'putri', 'child'])->default('all');
            $table->boolean('can_edit_calendar')->default(false);
            $table->unsignedBigInteger('child_santri_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('santri', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kartu', 32)->unique();
            $table->string('nama');
            $table->enum('gender', ['putra', 'putri'])->index();
            $table->enum('jenjang', ['Ibtidaiyah', 'Tsanawiyah', 'Aliyah', 'Tahfidz']);
            $table->string('kelas_diniyah', 20);
            $table->boolean('is_tahfidz')->default(false);
            $table->enum('tahfidz_group', ['MTs', 'MA', 'Lulus'])->nullable();
            $table->string('kamar', 20)->index();
            $table->date('tanggal_lahir');
            $table->string('desa', 100);
            $table->string('kecamatan', 100);
            $table->string('nama_wali');
            $table->string('telepon_wali', 30);
            $table->string('akun_walisantri', 80)->nullable();
            $table->enum('kategori', ['Reguler', 'Khodam'])->default('Reguler');
            $table->enum('status', ['Aktif', 'Alumni'])->default('Aktif')->index();
            $table->string('tahun_masuk', 10)->default('2026');
            $table->timestamps();
        });

        Schema::create('kegiatan', function (Blueprint $table) {
            $table->string('id', 30)->primary(); // subuh, dhuha, pulang_sekolah, dhuhur, asar, magrib, wethon, isya, diniyah
            $table->string('nama', 80);
            $table->string('short_nama', 30);
            $table->time('waktu');
            $table->enum('metode', ['scan', 'manual'])->default('scan');
            $table->unsignedTinyInteger('urutan');
        });

        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->string('kegiatan_id', 30);
            $table->foreign('kegiatan_id')->references('id')->on('kegiatan');
            $table->enum('status', ['Hadir', 'Sakit', 'Izin', 'Dispensasi', 'Pulang', 'Alpha']);
            $table->time('waktu_scan')->nullable();
            $table->enum('metode', ['scan', 'manual', 'izin', 'perpulangan', 'sistem'])->default('scan');
            $table->string('dicatat_oleh', 80);
            $table->timestamps();

            $table->unique(['santri_id', 'tanggal', 'kegiatan_id'], 'absensi_unik_harian');
        });

        Schema::create('perizinan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->string('kegiatan_id', 30); // kegiatan id or 'semua'
            $table->enum('status', ['Sakit', 'Izin', 'Dispensasi', 'Alpha']);
            $table->text('keterangan');
            $table->string('diinput_oleh', 80);
            $table->timestamps();
        });

        Schema::create('perpulangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->date('tanggal_pulang');
            $table->date('rencana_kembali');
            $table->date('waktu_kembali')->nullable();
            $table->text('keperluan');
            $table->enum('status', ['Sedang pulang', 'Terlambat', 'Sudah kembali', 'Kembali terlambat'])
                ->default('Sedang pulang')
                ->index();
            $table->boolean('sudah_sowan')->default(false);
            $table->string('bukti_foto_path')->nullable();
            $table->string('diinput_oleh', 80);
            $table->timestamps();
        });

        Schema::create('pelanggaran_master', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('nama');
            $table->enum('kategori', ['Pelanggaran kegiatan', 'Tata tertib pondok']);
            $table->enum('tingkat', ['Ringan', 'Sedang', 'Berat']);
            $table->unsignedSmallInteger('poin');
        });

        Schema::create('pelanggaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->string('master_id', 20);
            $table->foreign('master_id')->references('id')->on('pelanggaran_master');
            $table->string('kegiatan_id', 30)->nullable();
            $table->enum('kategori', ['Pelanggaran kegiatan', 'Tata tertib pondok']);
            $table->string('jenis');
            $table->enum('tingkat', ['Ringan', 'Sedang', 'Berat']);
            $table->unsignedSmallInteger('poin');
            $table->text('catatan')->nullable();
            $table->string('pencatat', 80);
            $table->string('tahun_ajaran', 15)->default('2026/2027')->index();
            $table->timestamps();
        });

        Schema::create('tabungan_tx', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->enum('jenis', ['Setor', 'Tarik']);
            $table->unsignedBigInteger('jumlah');
            $table->unsignedBigInteger('saldo_setelahnya');
            $table->string('catatan')->nullable();
            $table->string('diinput_oleh', 80);
            $table->timestamps();
        });

        Schema::create('kalender_kegiatan', function (Blueprint $table) {
            $table->date('tanggal')->primary();
            $table->enum('status', ['Biasa', 'Ujian', 'Libur'])->default('Biasa');
            $table->string('keterangan')->default('Kegiatan harian pondok berjalan normal.');
            $table->string('diubah_oleh', 80)->nullable();
            $table->timestamps();
        });

        Schema::create('keputusan_pengasuh', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->string('judul');
            $table->string('subjudul');
            $table->enum('tipe', ['poin_100', 'izin_darurat', 'pelanggaran_berat']);
            $table->enum('status', ['Menunggu', 'Disetujui', 'Ditolak', 'Diputuskan'])->default('Menunggu');
            $table->text('catatan_keputusan')->nullable();
            $table->date('tanggal');
            $table->timestamps();
        });

        Schema::create('walisantri_access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('walisantri_access_logs');
        Schema::dropIfExists('keputusan_pengasuh');
        Schema::dropIfExists('kalender_kegiatan');
        Schema::dropIfExists('tabungan_tx');
        Schema::dropIfExists('pelanggaran');
        Schema::dropIfExists('pelanggaran_master');
        Schema::dropIfExists('perpulangan');
        Schema::dropIfExists('perizinan');
        Schema::dropIfExists('absensi');
        Schema::dropIfExists('kegiatan');
        Schema::dropIfExists('santri');
        Schema::dropIfExists('users');
    }
};
