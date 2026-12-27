<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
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
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OperasionalWebController extends Controller
{
    // --- PERIZINAN ---
    public function perizinanIndex(Request $request): View
    {
        $user = $request->user();
        $santriList = Santri::forUser($user)->where('status', 'Aktif')->orderBy('nama')->get();
        $santriIds = $santriList->pluck('id');
        $kegiatanList = Kegiatan::orderBy('urutan')->get();

        $perizinanList = Perizinan::with(['santri', 'kegiatan'])
            ->whereIn('santri_id', $santriIds)
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15);

        return view('perizinan.index', compact('user', 'santriList', 'kegiatanList', 'perizinanList'));
    }

    public function perizinanStore(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'santri_id' => ['required', 'integer', 'exists:santri,id'],
            'tanggal' => ['required', 'date'],
            'kegiatan_id' => ['required', 'string', 'max:30'],
            'status' => ['required', 'in:Sakit,Izin,Dispensasi,Alpha'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        $santri = Santri::forUser($user)->findOrFail($data['santri_id']);

        DB::transaction(function () use ($santri, $data, $user) {
            Perizinan::create([
                'santri_id' => $santri->id,
                'tanggal' => $data['tanggal'],
                'kegiatan_id' => $data['kegiatan_id'],
                'status' => $data['status'],
                'keterangan' => $data['keterangan'],
                'diinput_oleh' => $user->name,
            ]);

            $targetKegiatan = $data['kegiatan_id'] === 'semua'
                ? Kegiatan::pluck('id')->all()
                : [$data['kegiatan_id']];

            foreach ($targetKegiatan as $kid) {
                Absensi::updateOrCreate(
                    ['santri_id' => $santri->id, 'tanggal' => $data['tanggal'], 'kegiatan_id' => $kid],
                    ['status' => $data['status'], 'waktu_scan' => null, 'metode' => 'izin', 'dicatat_oleh' => $user->name]
                );
            }
        });

        return back()->with('toast', ['type' => 'success', 'message' => "Perizinan {$santri->nama} tersimpan dan tersinkron ke Absensi."]);
    }

    public function perizinanDestroy(Request $request, int $id): RedirectResponse
    {
        $izin = Perizinan::with('santri')->findOrFail($id);
        Santri::forUser($request->user())->findOrFail($izin->santri_id);
        $izin->delete();

        return back()->with('toast', ['type' => 'success', 'message' => 'Data perizinan dihapus.']);
    }

    // --- PERPULANGAN ---
    public function perpulanganIndex(Request $request): View
    {
        $user = $request->user();
        $santriList = Santri::forUser($user)->where('status', 'Aktif')->orderBy('nama')->get();
        $santriIds = $santriList->pluck('id');

        $perpulanganList = Perpulangan::with('santri')
            ->whereIn('santri_id', $santriIds)
            ->latest('tanggal_pulang')
            ->latest('id')
            ->paginate(15);

        return view('perpulangan.index', compact('user', 'santriList', 'perpulanganList'));
    }

    public function perpulanganStore(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'santri_id' => ['required', 'integer', 'exists:santri,id'],
            'tanggal_pulang' => ['required', 'date'],
            'rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pulang'],
            'keperluan' => ['required', 'string', 'max:255'],
            'sudah_sowan' => ['accepted'],
            'bukti_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'sudah_sowan.accepted' => 'Wajib mencentang konfirmasi sudah sowan sebelum izin pulang.',
        ]);

        $santri = Santri::forUser($user)->findOrFail($data['santri_id']);

        $active = Perpulangan::where('santri_id', $santri->id)
            ->whereIn('status', ['Sedang pulang', 'Terlambat'])
            ->exists();

        if ($active) {
            return back()->with('toast', ['type' => 'warning', 'message' => "{$santri->nama} masih berstatus sedang pulang."]);
        }

        $buktiPath = $request->hasFile('bukti_foto')
            ? $request->file('bukti_foto')->store('bukti-perpulangan', 'public')
            : null;

        Perpulangan::create([
            'santri_id' => $santri->id,
            'tanggal_pulang' => $data['tanggal_pulang'],
            'rencana_kembali' => $data['rencana_kembali'],
            'keperluan' => $data['keperluan'],
            'status' => 'Sedang pulang',
            'sudah_sowan' => true,
            'bukti_foto_path' => $buktiPath,
            'diinput_oleh' => $user->name,
        ]);

        return back()->with('toast', ['type' => 'success', 'message' => "Izin pulang {$santri->nama} berhasil dicatat."]);
    }

    public function perpulanganReturn(Request $request, int $id): RedirectResponse
    {
        $row = Perpulangan::findOrFail($id);
        $santri = Santri::forUser($request->user())->findOrFail($row->santri_id);

        $today = Carbon::today();
        $isLate = $today->gt($row->rencana_kembali);
        $nextStatus = $isLate ? 'Kembali terlambat' : 'Sudah kembali';

        $row->update([
            'waktu_kembali' => $today->toDateString(),
            'status' => $nextStatus,
        ]);

        return back()->with('toast', ['type' => 'success', 'message' => "{$santri->nama} ditandai: {$nextStatus}."]);
    }

    // --- PELANGGARAN ---
    public function pelanggaranIndex(Request $request): View
    {
        $user = $request->user();
        $santriList = Santri::forUser($user)->where('status', 'Aktif')->orderBy('nama')->get();
        $santriIds = $santriList->pluck('id');
        $masterList = PelanggaranMaster::orderBy('poin')->get();

        $pelanggaranList = Pelanggaran::with('santri')
            ->whereIn('santri_id', $santriIds)
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15);

        $poinTotals = Pelanggaran::whereIn('santri_id', $santriIds)
            ->where('tahun_ajaran', '2026/2027')
            ->selectRaw('santri_id, SUM(poin) as total_poin')
            ->groupBy('santri_id')
            ->pluck('total_poin', 'santri_id');

        return view('pelanggaran.index', compact('user', 'santriList', 'masterList', 'pelanggaranList', 'poinTotals'));
    }

    public function pelanggaranStore(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'santri_id' => ['required', 'integer', 'exists:santri,id'],
            'master_id' => ['required', 'string', 'exists:pelanggaran_master,id'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $santri = Santri::forUser($user)->findOrFail($data['santri_id']);
        $master = PelanggaranMaster::findOrFail($data['master_id']);

        $totalPoin = DB::transaction(function () use ($santri, $master, $data, $user) {
            Pelanggaran::create([
                'santri_id' => $santri->id,
                'tanggal' => $data['tanggal'],
                'master_id' => $master->id,
                'kategori' => $master->kategori,
                'jenis' => $master->nama,
                'tingkat' => $master->tingkat,
                'poin' => $master->poin,
                'catatan' => $data['catatan'] ?? null,
                'pencatat' => $user->name,
                'tahun_ajaran' => '2026/2027',
            ]);

            $sum = (int) Pelanggaran::where('santri_id', $santri->id)
                ->where('tahun_ajaran', '2026/2027')
                ->sum('poin');

            if ($sum >= 100) {
                KeputusanPengasuh::firstOrCreate(
                    ['santri_id' => $santri->id, 'tipe' => 'poin_100', 'status' => 'Menunggu'],
                    [
                        'judul' => "{$santri->nama} (" . ucfirst($santri->gender) . ')',
                        'subjudul' => "Akumulasi mencapai {$sum} poin pelanggaran",
                        'tanggal' => $data['tanggal'],
                    ]
                );
            }

            return $sum;
        });

        $msg = $totalPoin >= 100
            ? "Pelanggaran dicatat. Total {$totalPoin} poin — dieskalasi otomatis ke Pengasuh!"
            : "Pelanggaran {$santri->nama} dicatat (+{$master->poin} poin, total {$totalPoin}).";

        return back()->with('toast', ['type' => $totalPoin >= 75 ? 'warning' : 'success', 'message' => $msg]);
    }

    public function pelanggaranDestroy(Request $request, int $id): RedirectResponse
    {
        $row = Pelanggaran::findOrFail($id);
        Santri::forUser($request->user())->findOrFail($row->santri_id);
        $row->delete();

        return back()->with('toast', ['type' => 'success', 'message' => 'Catatan pelanggaran dihapus.']);
    }

    // --- TABUNGAN ---
    public function tabunganIndex(Request $request): View
    {
        $user = $request->user();
        $santriList = Santri::forUser($user)->where('status', 'Aktif')->orderBy('nama')->get();
        $santriIds = $santriList->pluck('id');

        $setorMap = TabunganTx::whereIn('santri_id', $santriIds)
            ->where('jenis', 'Setor')
            ->selectRaw('santri_id, SUM(jumlah) as total')
            ->groupBy('santri_id')
            ->pluck('total', 'santri_id');
        $tarikMap = TabunganTx::whereIn('santri_id', $santriIds)
            ->where('jenis', 'Tarik')
            ->selectRaw('santri_id, SUM(jumlah) as total')
            ->groupBy('santri_id')
            ->pluck('total', 'santri_id');

        $saldoMap = [];
        $totalSaldo = 0;
        foreach ($santriList as $s) {
            $bal = (int) ($setorMap[$s->id] ?? 0) - (int) ($tarikMap[$s->id] ?? 0);
            $saldoMap[$s->id] = $bal;
            $totalSaldo += $bal;
        }

        $txList = TabunganTx::with('santri')
            ->whereIn('santri_id', $santriIds)
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15);

        return view('tabungan.index', compact('user', 'santriList', 'saldoMap', 'totalSaldo', 'txList'));
    }

    public function tabunganStore(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'santri_id' => ['required', 'integer', 'exists:santri,id'],
            'jenis' => ['required', 'in:Setor,Tarik'],
            'jumlah' => ['required', 'integer', 'min:1000'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:200'],
        ]);

        $santri = Santri::forUser($user)->findOrFail($data['santri_id']);

        $result = DB::transaction(function () use ($santri, $data, $user) {
            $setor = (int) TabunganTx::where('santri_id', $santri->id)->where('jenis', 'Setor')->lockForUpdate()->sum('jumlah');
            $tarik = (int) TabunganTx::where('santri_id', $santri->id)->where('jenis', 'Tarik')->lockForUpdate()->sum('jumlah');
            $saldo = $setor - $tarik;

            if ($data['jenis'] === 'Tarik' && $data['jumlah'] > $saldo) {
                return ['ok' => false, 'saldo' => $saldo];
            }

            $next = $data['jenis'] === 'Setor' ? $saldo + $data['jumlah'] : $saldo - $data['jumlah'];
            TabunganTx::create([
                'santri_id' => $santri->id,
                'tanggal' => $data['tanggal'],
                'jenis' => $data['jenis'],
                'jumlah' => $data['jumlah'],
                'saldo_setelahnya' => $next,
                'catatan' => $data['catatan'] ?? null,
                'diinput_oleh' => $user->name,
            ]);

            return ['ok' => true, 'saldo' => $next];
        });

        if (! $result['ok']) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Saldo tidak mencukupi (Rp ' . number_format($result['saldo'], 0, ',', '.') . '). Penarikan ditolak agar tidak minus.',
            ]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => "{$data['jenis']} Rp " . number_format($data['jumlah'], 0, ',', '.') . " untuk {$santri->nama} berhasil.",
        ]);
    }

    // --- LAPORAN BULANAN (TANPA PEMBAYARAN) ---
    public function laporanIndex(Request $request): View
    {
        $user = $request->user();
        $rawBulan = (string) $request->query('bulan', Carbon::today()->format('Y-m'));
        $bulan = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $rawBulan) ? $rawBulan : Carbon::today()->format('Y-m');
        $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $end = (clone $start)->endOfMonth();

        $santriList = Santri::forUser($user)->where('status', 'Aktif')->orderBy('nama')->get();

        $rows = $santriList->map(function ($s) use ($start, $end) {
            $abs = Absensi::where('santri_id', $s->id)->whereBetween('tanggal', [$start, $end])->get();
            $poin = (int) Pelanggaran::where('santri_id', $s->id)->whereBetween('tanggal', [$start, $end])->sum('poin');
            $pulang = Perpulangan::where('santri_id', $s->id)->whereBetween('tanggal_pulang', [$start, $end])->count();
            $setor = (int) TabunganTx::where('santri_id', $s->id)->where('jenis', 'Setor')->sum('jumlah');
            $tarik = (int) TabunganTx::where('santri_id', $s->id)->where('jenis', 'Tarik')->sum('jumlah');

            return [
                'santri' => $s,
                'hadir' => $abs->where('status', 'Hadir')->count(),
                'sakit' => $abs->where('status', 'Sakit')->count(),
                'izin' => $abs->whereIn('status', ['Izin', 'Dispensasi'])->count(),
                'alpha' => $abs->where('status', 'Alpha')->count(),
                'perpulangan' => $pulang,
                'poin' => $poin,
                'saldo' => $setor - $tarik,
            ];
        });

        return view('laporan.index', compact('user', 'bulan', 'start', 'rows'));
    }

    // --- KALENDER KEGIATAN ---
    public function kalenderIndex(Request $request): View
    {
        $user = $request->user();
        $rawBulan = (string) $request->query('bulan', Carbon::today()->format('Y-m'));
        $bulan = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $rawBulan) ? $rawBulan : Carbon::today()->format('Y-m');
        $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $end = (clone $start)->endOfMonth();

        $entries = KalenderKegiatan::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy('tanggal');

        return view('kalender.index', compact('user', 'bulan', 'start', 'end', 'entries'));
    }

    public function kalenderUpdate(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->can_edit_calendar, 403, 'Hanya Pengurus Putra 1 yang dapat mengubah kalender.');

        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'in:Biasa,Ujian,Libur'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        KalenderKegiatan::updateOrCreate(
            ['tanggal' => $data['tanggal']],
            [
                'status' => $data['status'],
                'keterangan' => $data['keterangan'],
                'diubah_oleh' => $user->name,
            ]
        );

        return back()->with('toast', ['type' => 'success', 'message' => 'Kalender kegiatan diperbarui.']);
    }

    // --- KEPUTUSAN PENGASUH ---
    public function keputusanDecide(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isPengasuh(), 403);

        $data = $request->validate([
            'status' => ['required', 'in:Disetujui,Ditolak,Diputuskan'],
            'catatan_keputusan' => ['nullable', 'string', 'max:400'],
        ]);

        $item = KeputusanPengasuh::findOrFail($id);
        $item->update($data);

        return back()->with('toast', ['type' => 'success', 'message' => "Keputusan untuk {$item->judul} disimpan ({$data['status']})."]);
    }
}
