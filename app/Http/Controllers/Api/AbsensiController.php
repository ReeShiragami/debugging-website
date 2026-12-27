<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    /**
     * Pemindaian cepat Barcode / QR Code santri (target <= 5-7 menit / 170 santri).
     */
    public function scan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kode_kartu' => ['required', 'string', 'max:40'],
            'tanggal' => ['required', 'date'],
            'kegiatan_id' => ['required', 'string', 'exists:kegiatan,id'],
        ]);

        $user = $request->user();
        $santri = Santri::where('kode_kartu', strtoupper(trim($data['kode_kartu'])))->first();

        if (! $santri) {
            return response()->json([
                'outcome' => 'not_found',
                'message' => 'Kartu tidak ditemukan di database santri.',
            ], 404);
        }

        // 1. Tolak lintas asrama (putra tidak boleh scan putri dan sebaliknya)
        if ($user->gender_scope !== 'all' && $santri->gender !== $user->gender_scope) {
            return response()->json([
                'outcome' => 'wrong_gender',
                'message' => "Akses ditolak: Kartu santri {$santri->gender} tidak dapat discan oleh akun pengurus {$user->gender_scope}.",
                'santri' => $santri->only(['id', 'nama', 'gender', 'jenjang', 'kamar']),
            ], 403);
        }

        // 2. Cek apakah santri berstatus sedang pulang
        $pulang = DB::table('perpulangan')
            ->where('santri_id', $santri->id)
            ->whereIn('status', ['Sedang pulang', 'Terlambat'])
            ->first();

        if ($pulang) {
            return response()->json([
                'outcome' => 'pulang',
                'message' => "Berstatus Sedang Pulang (rencana kembali {$pulang->rencana_kembali}).",
                'santri' => $santri->only(['id', 'nama', 'jenjang', 'kamar']),
            ], 409);
        }

        // 3. Cek duplikat scan pada kegiatan & tanggal yang sama
        $existing = DB::table('absensi')
            ->where('santri_id', $santri->id)
            ->where('tanggal', $data['tanggal'])
            ->where('kegiatan_id', $data['kegiatan_id'])
            ->first();

        if ($existing) {
            $jam = $existing->waktu_scan ? substr($existing->waktu_scan, 0, 5) : '-';
            return response()->json([
                'outcome' => 'duplicate',
                'message' => "Sudah tercatat {$existing->status} pukul {$jam} oleh {$existing->dicatat_oleh}.",
                'santri' => $santri->only(['id', 'nama', 'jenjang', 'kamar']),
            ], 409);
        }

        $nowTime = now()->format('H:i:s');
        DB::table('absensi')->insert([
            'santri_id' => $santri->id,
            'tanggal' => $data['tanggal'],
            'kegiatan_id' => $data['kegiatan_id'],
            'status' => 'Hadir',
            'waktu_scan' => $nowTime,
            'metode' => 'scan',
            'dicatat_oleh' => $user->name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'outcome' => 'success',
            'message' => "Kehadiran {$santri->nama} berhasil dicatat.",
            'waktu_scan' => substr($nowTime, 0, 5),
            'santri' => $santri->only(['id', 'kode_kartu', 'nama', 'jenjang', 'kamar']),
        ], 201);
    }

    /**
     * Input manual (khusus Diniyah atau cadangan kartu rusak/tertinggal).
     */
    public function manual(Request $request): JsonResponse
    {
        $data = $request->validate([
            'santri_id' => ['required', 'integer', 'exists:santri,id'],
            'tanggal' => ['required', 'date'],
            'kegiatan_id' => ['required', 'string', 'exists:kegiatan,id'],
            'status' => ['required', 'in:Hadir,Sakit,Izin,Dispensasi,Pulang,Alpha'],
        ]);

        $user = $request->user();
        $santri = Santri::forUser($user)->findOrFail($data['santri_id']);

        DB::table('absensi')->updateOrInsert(
            [
                'santri_id' => $santri->id,
                'tanggal' => $data['tanggal'],
                'kegiatan_id' => $data['kegiatan_id'],
            ],
            [
                'status' => $data['status'],
                'waktu_scan' => $data['status'] === 'Hadir' ? now()->format('H:i:s') : null,
                'metode' => 'manual',
                'dicatat_oleh' => $user->name,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return response()->json(['message' => 'Status absensi berhasil diperbarui.']);
    }

    /**
     * Tutup sesi absensi: tandai otomatis Alpha bagi santri tanpa keterangan,
     * kecuali bila tanggal kalender berstatus Libur.
     */
    public function closeSession(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'kegiatan_id' => ['required', 'string', 'exists:kegiatan,id'],
        ]);

        $user = $request->user();
        $kalender = DB::table('kalender_kegiatan')->where('tanggal', $data['tanggal'])->first();
        if ($kalender && $kalender->status === 'Libur') {
            return response()->json([
                'message' => 'Tanggal libur: sesi ditutup tanpa menandai Alpha.',
                'marked_alpha' => 0,
            ]);
        }

        $activeIds = Santri::forUser($user)->where('status', 'Aktif')->pluck('id');
        $alreadyRecorded = DB::table('absensi')
            ->where('tanggal', $data['tanggal'])
            ->where('kegiatan_id', $data['kegiatan_id'])
            ->whereIn('santri_id', $activeIds)
            ->pluck('santri_id');

        $pulangIds = DB::table('perpulangan')
            ->whereIn('status', ['Sedang pulang', 'Terlambat'])
            ->whereIn('santri_id', $activeIds)
            ->pluck('santri_id');

        $unmarked = $activeIds->diff($alreadyRecorded)->diff($pulangIds);

        $rows = $unmarked->map(fn ($id) => [
            'santri_id' => $id,
            'tanggal' => $data['tanggal'],
            'kegiatan_id' => $data['kegiatan_id'],
            'status' => 'Alpha',
            'waktu_scan' => null,
            'metode' => 'sistem',
            'dicatat_oleh' => $user->name,
            'created_at' => now(),
            'updated_at' => now(),
        ])->values()->all();

        if (! empty($rows)) {
            DB::table('absensi')->insert($rows);
        }

        return response()->json([
            'message' => 'Sesi absensi berhasil ditutup.',
            'marked_alpha' => count($rows),
        ]);
    }
}
