<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperasionalController extends Controller
{
    /**
     * Transaksi Tabungan anti-minus dengan DB transaction & lock baris.
     */
    public function tabunganTransaksi(Request $request): JsonResponse
    {
        $data = $request->validate([
            'santri_id' => ['required', 'integer', 'exists:santri,id'],
            'jenis' => ['required', 'in:Setor,Tarik'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
        ]);

        $user = $request->user();
        $santri = Santri::forUser($user)->findOrFail($data['santri_id']);

        return DB::transaction(function () use ($santri, $data, $user) {
            $totalSetor = DB::table('tabungan_tx')
                ->where('santri_id', $santri->id)
                ->where('jenis', 'Setor')
                ->lockForUpdate()
                ->sum('jumlah');

            $totalTarik = DB::table('tabungan_tx')
                ->where('santri_id', $santri->id)
                ->where('jenis', 'Tarik')
                ->lockForUpdate()
                ->sum('jumlah');

            $saldo = (int) $totalSetor - (int) $totalTarik;

            if ($data['jenis'] === 'Tarik' && $data['jumlah'] > $saldo) {
                return response()->json([
                    'message' => 'Saldo tidak mencukupi. Penarikan ditolak agar saldo tidak minus.',
                    'saldo_tersedia' => $saldo,
                ], 422);
            }

            $nextSaldo = $data['jenis'] === 'Setor'
                ? $saldo + $data['jumlah']
                : $saldo - $data['jumlah'];

            $id = DB::table('tabungan_tx')->insertGetId([
                'santri_id' => $santri->id,
                'tanggal' => $data['tanggal'],
                'jenis' => $data['jenis'],
                'jumlah' => $data['jumlah'],
                'saldo_setelahnya' => $nextSaldo,
                'diinput_oleh' => $user->name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'id' => $id,
                'saldo_setelahnya' => $nextSaldo,
            ], 201);
        });
    }

    /**
     * Perpulangan santri: wajib sowan & tolak duplikat status sedang pulang.
     */
    public function storePerpulangan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'santri_id' => ['required', 'integer', 'exists:santri,id'],
            'tanggal_pulang' => ['required', 'date'],
            'rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pulang'],
            'keperluan' => ['required', 'string', 'max:255'],
            'sudah_sowan' => ['accepted'],
            'bukti_foto' => ['nullable', 'image', 'max:4096'],
        ]);

        $user = $request->user();
        $santri = Santri::forUser($user)->findOrFail($data['santri_id']);

        $active = DB::table('perpulangan')
            ->where('santri_id', $santri->id)
            ->whereIn('status', ['Sedang pulang', 'Terlambat'])
            ->exists();

        if ($active) {
            return response()->json([
                'message' => "{$santri->nama} masih berstatus sedang pulang.",
            ], 409);
        }

        $buktiPath = $request->hasFile('bukti_foto')
            ? $request->file('bukti_foto')->store('bukti-perpulangan', 'public')
            : null;

        $id = DB::table('perpulangan')->insertGetId([
            'santri_id' => $santri->id,
            'tanggal_pulang' => $data['tanggal_pulang'],
            'rencana_kembali' => $data['rencana_kembali'],
            'keperluan' => $data['keperluan'],
            'status' => 'Sedang pulang',
            'sudah_sowan' => true,
            'bukti_foto_path' => $buktiPath,
            'diinput_oleh' => $user->name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id, 'status' => 'Sedang pulang'], 201);
    }

    /**
     * Ubah status kalender kegiatan: khusus Pengurus Putra 1.
     */
    public function updateKalender(Request $request, string $tanggal): JsonResponse
    {
        $user = $request->user();
        if (! $user->can_edit_calendar) {
            return response()->json([
                'message' => 'Hanya Pengurus Putra 1 yang dapat mengubah kalender kegiatan.',
            ], 403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:Biasa,Ujian,Libur'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        DB::table('kalender_kegiatan')->updateOrInsert(
            ['tanggal' => $tanggal],
            [
                'status' => $data['status'],
                'keterangan' => $data['keterangan'],
                'diubah_oleh' => $user->name,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return response()->json(['message' => 'Kalender kegiatan diperbarui.']);
    }
}
