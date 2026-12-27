<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\KalenderKegiatan;
use App\Models\Kegiatan;
use App\Models\Perpulangan;
use App\Models\Santri;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tanggal = $request->query('tanggal', Carbon::today()->toDateString());
        $kegiatanList = Kegiatan::orderBy('urutan')->get();
        $kegiatanId = $request->query('kegiatan_id', $kegiatanList->first()?->id ?? 'subuh');
        $activeKegiatan = $kegiatanList->firstWhere('id', $kegiatanId) ?? $kegiatanList->first();

        $santriList = Santri::forUser($user)->where('status', 'Aktif')->orderBy('nama')->get();
        $santriIds = $santriList->pluck('id');

        $records = Absensi::with('santri')
            ->whereDate('tanggal', $tanggal)
            ->where('kegiatan_id', $kegiatanId)
            ->whereIn('santri_id', $santriIds)
            ->latest('updated_at')
            ->get()
            ->keyBy('santri_id');

        $pulangIds = Perpulangan::whereIn('santri_id', $santriIds)
            ->whereIn('status', ['Sedang pulang', 'Terlambat'])
            ->pluck('santri_id')
            ->all();

        $kalenderDay = KalenderKegiatan::find($tanggal);

        $summary = [
            'hadir' => $records->where('status', 'Hadir')->count(),
            'sakit' => $records->where('status', 'Sakit')->count(),
            'izin' => $records->where('status', 'Izin')->count(),
            'dispensasi' => $records->where('status', 'Dispensasi')->count(),
            'pulang' => count($pulangIds),
            'alpha' => $records->where('status', 'Alpha')->count(),
            'belum' => max(0, $santriList->count() - $records->count() - count($pulangIds)),
        ];

        return view('absensi.index', compact(
            'user',
            'tanggal',
            'kegiatanId',
            'activeKegiatan',
            'kegiatanList',
            'santriList',
            'records',
            'pulangIds',
            'kalenderDay',
            'summary'
        ));
    }

    public function scan(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'kode_kartu' => ['required', 'string', 'max:40'],
            'tanggal' => ['required', 'date'],
            'kegiatan_id' => ['required', 'string', 'exists:kegiatan,id'],
        ]);

        $user = $request->user();
        $kode = strtoupper(trim($data['kode_kartu']));
        $santri = Santri::where('kode_kartu', $kode)->first();

        if (! $santri) {
            return $this->scanResponse($request, 'not_found', 'Kartu tidak terdaftar di database santri.', null, 404);
        }

        if ($user->gender_scope !== 'all' && $santri->gender !== $user->gender_scope) {
            return $this->scanResponse(
                $request,
                'wrong_gender',
                "Akses ditolak: Kartu santri {$santri->gender} tidak dapat dipindai oleh akun {$user->scopeLabel()}.",
                $santri->only(['id', 'nama', 'gender', 'jenjang', 'kamar']),
                403
            );
        }

        $pulang = Perpulangan::where('santri_id', $santri->id)
            ->whereIn('status', ['Sedang pulang', 'Terlambat'])
            ->first();

        if ($pulang) {
            return $this->scanResponse(
                $request,
                'pulang',
                "{$santri->nama} sedang berstatus pulang (rencana kembali {$pulang->rencana_kembali->format('d/m/Y')}).",
                $santri->only(['id', 'nama', 'jenjang', 'kamar']),
                409
            );
        }

        $existing = Absensi::where('santri_id', $santri->id)
            ->whereDate('tanggal', $data['tanggal'])
            ->where('kegiatan_id', $data['kegiatan_id'])
            ->first();

        if ($existing) {
            $jam = $existing->waktu_scan ? substr($existing->waktu_scan, 0, 5) : '-';
            return $this->scanResponse(
                $request,
                'duplicate',
                "{$santri->nama} sudah tercatat {$existing->status} pukul {$jam} oleh {$existing->dicatat_oleh}.",
                $santri->only(['id', 'nama', 'jenjang', 'kamar']),
                409
            );
        }

        $nowTime = now()->format('H:i:s');
        try {
            Absensi::create([
                'santri_id' => $santri->id,
                'tanggal' => $data['tanggal'],
                'kegiatan_id' => $data['kegiatan_id'],
                'status' => 'Hadir',
                'waktu_scan' => $nowTime,
                'metode' => 'scan',
                'dicatat_oleh' => $user->name,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Perangkat lain menyimpan santri yang sama sepersekian detik lebih dulu.
            return $this->scanResponse(
                $request,
                'duplicate',
                "{$santri->nama} sudah tercatat.",
                $santri->only(['id', 'nama', 'jenjang', 'kamar']),
                409
            );
        }

        return $this->scanResponse(
            $request,
            'success',
            "Hadir tercatat untuk {$santri->nama} pukul " . substr($nowTime, 0, 5) . '.',
            $santri->only(['id', 'kode_kartu', 'nama', 'jenjang', 'kamar']),
            201
        );
    }

    public function manual(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'santri_id' => ['required', 'integer', 'exists:santri,id'],
            'tanggal' => ['required', 'date'],
            'kegiatan_id' => ['required', 'string', 'exists:kegiatan,id'],
            'status' => ['required', 'in:Hadir,Sakit,Izin,Dispensasi,Pulang,Alpha'],
        ]);

        $user = $request->user();
        $santri = Santri::forUser($user)->findOrFail($data['santri_id']);

        Absensi::updateOrCreate(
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
            ]
        );

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Status {$santri->nama} diperbarui menjadi {$data['status']}.",
        ]);
    }

    public function closeSession(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'kegiatan_id' => ['required', 'string', 'exists:kegiatan,id'],
        ]);

        $user = $request->user();
        $kalender = KalenderKegiatan::find($data['tanggal']);

        if ($kalender && $kalender->status === 'Libur') {
            return back()->with('toast', [
                'type' => 'info',
                'message' => 'Tanggal berstatus Libur: sesi ditutup tanpa menandai Alpha.',
            ]);
        }

        $activeIds = Santri::forUser($user)->where('status', 'Aktif')->pluck('id');
        $recorded = Absensi::whereDate('tanggal', $data['tanggal'])
            ->where('kegiatan_id', $data['kegiatan_id'])
            ->whereIn('santri_id', $activeIds)
            ->pluck('santri_id');
        $pulangIds = Perpulangan::whereIn('status', ['Sedang pulang', 'Terlambat'])
            ->whereIn('santri_id', $activeIds)
            ->pluck('santri_id');

        $unmarked = $activeIds->diff($recorded)->diff($pulangIds);
        foreach ($unmarked as $santriId) {
            Absensi::create([
                'santri_id' => $santriId,
                'tanggal' => $data['tanggal'],
                'kegiatan_id' => $data['kegiatan_id'],
                'status' => 'Alpha',
                'waktu_scan' => null,
                'metode' => 'sistem',
                'dicatat_oleh' => $user->name,
            ]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Sesi ditutup. ' . $unmarked->count() . ' santri tanpa keterangan ditandai Alpha.',
        ]);
    }

    public function cards(Request $request): View
    {
        $user = $request->user();
        $query = Santri::forUser($user)->where('status', 'Aktif');
        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->string('jenjang'));
        }
        $santriList = $query->orderBy('kamar')->orderBy('nama')->get();

        return view('absensi.cards', compact('user', 'santriList'));
    }

    private function scanResponse(Request $request, string $outcome, string $message, ?array $santri, int $status): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'outcome' => $outcome,
                'message' => $message,
                'santri' => $santri,
            ], $status);
        }

        $type = $outcome === 'success' ? 'success' : ($outcome === 'duplicate' || $outcome === 'pulang' ? 'warning' : 'error');

        return back()->with('scan_feedback', [
            'outcome' => $outcome,
            'message' => $message,
            'santri' => $santri,
        ])->with('toast', ['type' => $type, 'message' => $message]);
    }
}
