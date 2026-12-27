<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\KalenderKegiatan;
use App\Models\Kegiatan;
use App\Models\KeputusanPengasuh;
use App\Models\Pelanggaran;
use App\Models\Perpulangan;
use App\Models\Santri;
use App\Models\TabunganTx;
use App\Models\WalisantriAccessLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();
        $kalenderToday = KalenderKegiatan::find($today);

        // Portal Pengasuh
        if ($user->isPengasuh()) {
            $totalSantriAktif = Santri::where('status', 'Aktif')->count();
            $putraAktif = Santri::where('status', 'Aktif')->where('gender', 'putra')->count();
            $putriAktif = Santri::where('status', 'Aktif')->where('gender', 'putri')->count();

            $izinHariIni = Absensi::whereDate('tanggal', $today)->whereIn('status', ['Izin', 'Dispensasi'])->count();
            $sakitHariIni = Absensi::whereDate('tanggal', $today)->where('status', 'Sakit')->count();
            $pulangAktif = Perpulangan::whereIn('status', ['Sedang pulang', 'Terlambat'])->count();
            $alphaHariIni = Absensi::whereDate('tanggal', $today)->where('status', 'Alpha')->count();

            $keputusanList = KeputusanPengasuh::with('santri')
                ->orderByRaw("CASE WHEN status = 'Menunggu' THEN 0 ELSE 1 END")
                ->latest('tanggal')
                ->get();

            return view('pengasuh.index', compact(
                'user',
                'today',
                'kalenderToday',
                'totalSantriAktif',
                'putraAktif',
                'putriAktif',
                'izinHariIni',
                'sakitHariIni',
                'pulangAktif',
                'alphaHariIni',
                'keputusanList'
            ));
        }

        // Portal Walisantri (auto-log akses hari ini)
        if ($user->isWalisantri()) {
            WalisantriAccessLog::create([
                'user_id' => $user->id,
                'tanggal' => $today,
            ]);

            $santri = Santri::forUser($user)->first();
            $absensiToday = $santri
                ? Absensi::with('kegiatan')->where('santri_id', $santri->id)->whereDate('tanggal', $today)->get()
                : collect();
            $totalPoin = $santri
                ? (int) Pelanggaran::where('santri_id', $santri->id)->where('tahun_ajaran', '2026/2027')->sum('poin')
                : 0;
            $riwayatPelanggaran = $santri
                ? Pelanggaran::where('santri_id', $santri->id)->latest('tanggal')->limit(5)->get()
                : collect();
            $setor = $santri ? (int) TabunganTx::where('santri_id', $santri->id)->where('jenis', 'Setor')->sum('jumlah') : 0;
            $tarik = $santri ? (int) TabunganTx::where('santri_id', $santri->id)->where('jenis', 'Tarik')->sum('jumlah') : 0;
            $saldo = $setor - $tarik;
            $tabunganRecent = $santri
                ? TabunganTx::where('santri_id', $santri->id)->latest('tanggal')->latest('id')->limit(5)->get()
                : collect();
            $perpulanganActive = $santri
                ? Perpulangan::where('santri_id', $santri->id)->whereIn('status', ['Sedang pulang', 'Terlambat'])->first()
                : null;

            return view('walisantri.index', compact(
                'user',
                'today',
                'kalenderToday',
                'santri',
                'absensiToday',
                'totalPoin',
                'riwayatPelanggaran',
                'saldo',
                'tabunganRecent',
                'perpulanganActive'
            ));
        }

        // Dashboard Pengurus (Putra 1 / Putra 2 / Putri 1)
        $santriQuery = Santri::forUser($user);
        $activeIds = (clone $santriQuery)->where('status', 'Aktif')->pluck('id');
        $totalAktif = $activeIds->count();
        $totalTahfidz = (clone $santriQuery)->where('status', 'Aktif')->where('is_tahfidz', true)->count();

        $hadirToday = Absensi::whereDate('tanggal', $today)
            ->whereIn('santri_id', $activeIds)
            ->where('status', 'Hadir')
            ->count();
        $izinSakitToday = Absensi::whereDate('tanggal', $today)
            ->whereIn('santri_id', $activeIds)
            ->whereIn('status', ['Sakit', 'Izin', 'Dispensasi'])
            ->count();
        $sedangPulang = Perpulangan::whereIn('santri_id', $activeIds)
            ->whereIn('status', ['Sedang pulang', 'Terlambat'])
            ->count();
        $alphaToday = Absensi::whereDate('tanggal', $today)
            ->whereIn('santri_id', $activeIds)
            ->where('status', 'Alpha')
            ->count();

        $totalSetor = (int) TabunganTx::whereIn('santri_id', $activeIds)->where('jenis', 'Setor')->sum('jumlah');
        $totalTarik = (int) TabunganTx::whereIn('santri_id', $activeIds)->where('jenis', 'Tarik')->sum('jumlah');
        $totalSaldo = $totalSetor - $totalTarik;

        // Data grafik Chart.js (7 hari terakhir & distribusi status)
        $kegiatanList = Kegiatan::orderBy('urutan')->get();
        $attendanceLabels = [];
        $attendanceHadir = [];
        $attendanceAlpha = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i)->toDateString();
            $attendanceLabels[] = Carbon::parse($d)->translatedFormat('d M');
            $attendanceHadir[] = Absensi::whereDate('tanggal', $d)->whereIn('santri_id', $activeIds)->where('status', 'Hadir')->count();
            $attendanceAlpha[] = Absensi::whereDate('tanggal', $d)->whereIn('santri_id', $activeIds)->where('status', 'Alpha')->count();
        }

        $jenjangCounts = (clone $santriQuery)->where('status', 'Aktif')
            ->selectRaw('jenjang, COUNT(*) as total')
            ->groupBy('jenjang')
            ->pluck('total', 'jenjang');

        $pelanggaranPerTingkat = [
            'Ringan' => Pelanggaran::whereIn('santri_id', $activeIds)->where('tingkat', 'Ringan')->count(),
            'Sedang' => Pelanggaran::whereIn('santri_id', $activeIds)->where('tingkat', 'Sedang')->count(),
            'Berat' => Pelanggaran::whereIn('santri_id', $activeIds)->where('tingkat', 'Berat')->count(),
        ];

        $waliAccessLabels = [];
        $waliAccessValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i)->toDateString();
            $waliAccessLabels[] = Carbon::parse($d)->translatedFormat('d M');
            $waliAccessValues[] = WalisantriAccessLog::whereDate('tanggal', $d)->count();
        }

        $upcomingKalender = KalenderKegiatan::whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal')
            ->limit(4)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'today',
            'kalenderToday',
            'totalAktif',
            'totalTahfidz',
            'hadirToday',
            'izinSakitToday',
            'sedangPulang',
            'alphaToday',
            'totalSaldo',
            'kegiatanList',
            'attendanceLabels',
            'attendanceHadir',
            'attendanceAlpha',
            'jenjangCounts',
            'pelanggaranPerTingkat',
            'waliAccessLabels',
            'waliAccessValues',
            'upcomingKalender'
        ));
    }
}
