@extends('layouts.app')

@section('title', 'Beranda — SIPAR Abu Dzarrin Al Ridlwan')
@section('page_title', 'Beranda Operasional')

@section('content')
{{-- Header Mobile Super-App ala Pusaka --}}
<div class="lg:hidden emerald-hero islamic-pattern text-white px-5 pt-6 pb-14 rounded-b-[28px]">
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <x-brand-mark size="sm" />
            <div class="min-w-0">
                <p class="text-[11px] text-emerald-100/85">Assalamu'alaikum,</p>
                <p class="text-sm font-bold truncate">{{ $user->name }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-3 py-1.5 rounded-xl border border-white/25 bg-white/10 text-xs font-semibold">Keluar</button>
        </form>
    </div>
    <div class="mt-4 flex items-center gap-2">
        <span class="px-2.5 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-semibold">
            {{ $user->scopeLabel() }}
        </span>
        <span class="px-2.5 py-1 rounded-full bg-[#FCF6E8] text-[#8F6516] text-[11px] font-semibold">
            Kalender: {{ $kalenderToday?->status ?? 'Biasa' }}
        </span>
    </div>
</div>

<div class="px-4 lg:px-7 -mt-9 lg:mt-6 relative z-10 space-y-5">
    {{-- Hero Card Mobile / KPI Grid Desktop --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 lg:gap-4">
        <div class="soft-card-lg lg:soft-card rounded-2xl p-4 lg:p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#52665E]">Santri Aktif</p>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-[#0F5C42] flex items-center justify-center"><i data-lucide="users" class="w-4 h-4"></i></span>
            </div>
            <p class="text-2xl lg:text-3xl font-extrabold text-[#172621] tabular-nums mt-2">{{ number_format($totalAktif) }}</p>
            <p class="text-[11px] text-[#52665E] mt-1">{{ $totalTahfidz }} mengikuti Tahfidz</p>
        </div>

        <div class="soft-card-lg lg:soft-card rounded-2xl p-4 lg:p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#52665E]">Hadir Hari Ini</p>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center"><i data-lucide="check-circle-2" class="w-4 h-4"></i></span>
            </div>
            <p class="text-2xl lg:text-3xl font-extrabold text-[#0F5C42] tabular-nums mt-2">{{ number_format($hadirToday) }}</p>
            <p class="text-[11px] text-[#52665E] mt-1">{{ $izinSakitToday }} izin / sakit</p>
        </div>

        <div class="soft-card rounded-2xl p-4 lg:p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#52665E]">Sedang Pulang</p>
                <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center"><i data-lucide="log-out" class="w-4 h-4"></i></span>
            </div>
            <p class="text-2xl lg:text-3xl font-extrabold text-[#172621] tabular-nums mt-2">{{ number_format($sedangPulang) }}</p>
            <p class="text-[11px] text-rose-700 mt-1">{{ $alphaToday }} catatan alpha hari ini</p>
        </div>

        <div class="soft-card rounded-2xl p-4 lg:p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#52665E]">Total Tabungan</p>
                <span class="w-8 h-8 rounded-xl bg-[#FCF6E8] text-[#9A6E1B] flex items-center justify-center"><i data-lucide="wallet" class="w-4 h-4"></i></span>
            </div>
            <p class="text-xl lg:text-2xl font-extrabold text-[#172621] tabular-nums mt-2">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</p>
            <p class="text-[11px] text-[#52665E] mt-1">Saldo bersih santri</p>
        </div>
    </div>

    {{-- Grid Shortcut Squircle Mobile ala Pusaka --}}
    @php
        $shortcuts = [
            ['route' => 'absensi.index', 'label' => 'Scan QR', 'icon' => 'scan-line', 'bg' => 'bg-emerald-50 text-[#0F5C42]'],
            ['route' => 'santri.index', 'label' => 'Data Santri', 'icon' => 'users', 'bg' => 'bg-teal-50 text-teal-700'],
            ['route' => 'perizinan.index', 'label' => 'Perizinan', 'icon' => 'file-check-2', 'bg' => 'bg-sky-50 text-sky-700'],
            ['route' => 'perpulangan.index', 'label' => 'Perpulangan', 'icon' => 'home', 'bg' => 'bg-indigo-50 text-indigo-700'],
            ['route' => 'pelanggaran.index', 'label' => 'Pelanggaran', 'icon' => 'shield-alert', 'bg' => 'bg-rose-50 text-rose-700'],
            ['route' => 'tabungan.index', 'label' => 'Tabungan', 'icon' => 'wallet', 'bg' => 'bg-amber-50 text-amber-700'],
            ['route' => 'laporan.index', 'label' => 'Laporan', 'icon' => 'bar-chart-3', 'bg' => 'bg-emerald-50 text-emerald-700'],
            ['route' => 'kalender.index', 'label' => 'Kalender', 'icon' => 'calendar-days', 'bg' => 'bg-[#FCF6E8] text-[#9A6E1B]'],
        ];
    @endphp
    <div class="lg:hidden soft-card rounded-2xl p-4">
        <div class="grid grid-cols-4 gap-3">
            @foreach ($shortcuts as $sc)
            <a href="{{ route($sc['route']) }}" class="flex flex-col items-center gap-1.5 text-center">
                <span class="w-12 h-12 rounded-2xl {{ $sc['bg'] }} flex items-center justify-center shadow-xs">
                    <i data-lucide="{{ $sc['icon'] }}" class="w-5 h-5"></i>
                </span>
                <span class="text-[11px] font-semibold text-[#172621] leading-tight">{{ $sc['label'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    {{-- 4 Grafik Analitik (Chart.js) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-8 soft-card rounded-2xl p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-[#172621]">Tren Absensi 7 Hari Terakhir</h2>
                    <p class="text-xs text-[#52665E]">Perbandingan catatan Hadir vs Alpha</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-[#0F5C42] text-[11px] font-semibold">Live DB</span>
            </div>
            <div class="h-64"><canvas id="chartAttendance"></canvas></div>
        </div>

        <div class="lg:col-span-4 soft-card rounded-2xl p-5 flex flex-col">
            <h2 class="text-sm font-bold text-[#172621]">Sebaran Jenjang</h2>
            <p class="text-xs text-[#52665E] mb-4">Santri aktif berdasarkan jenjang</p>
            <div class="h-52 flex-1"><canvas id="chartJenjang"></canvas></div>
        </div>

        <div class="lg:col-span-4 soft-card rounded-2xl p-5">
            <h2 class="text-sm font-bold text-[#172621]">Pelanggaran per Tingkat</h2>
            <p class="text-xs text-[#52665E] mb-4">Akumulasi tahun ajaran berjalan</p>
            <div class="h-52"><canvas id="chartPelanggaran"></canvas></div>
        </div>

        <div class="lg:col-span-4 soft-card rounded-2xl p-5">
            <h2 class="text-sm font-bold text-[#172621]">Kunjungan Portal Walisantri</h2>
            <p class="text-xs text-[#52665E] mb-4">Tercatat otomatis saat wali login</p>
            <div class="h-52"><canvas id="chartWali"></canvas></div>
        </div>

        <div class="lg:col-span-4 soft-card rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-bold text-[#172621]">Agenda Kalender</h2>
                <a href="{{ route('kalender.index') }}" class="text-xs font-semibold text-[#0F5C42] hover:underline">Lihat semua</a>
            </div>
            <div class="space-y-2.5">
                @forelse ($upcomingKalender as $ev)
                <div class="rounded-xl border border-[#E6ECE9] p-3 flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-[#172621]">{{ \Carbon\Carbon::parse($ev->tanggal)->translatedFormat('d M Y') }}</p>
                        <p class="text-xs text-[#52665E] mt-0.5 line-clamp-2">{{ $ev->keterangan }}</p>
                    </div>
                    <x-badge-status :status="$ev->status" />
                </div>
                @empty
                <p class="text-xs text-[#52665E]">Belum ada catatan kalender khusus.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const attendanceCtx = document.getElementById('chartAttendance');
    if (attendanceCtx) {
        new Chart(attendanceCtx, {
            type: 'bar',
            data: {
                labels: @json($attendanceLabels),
                datasets: [
                    { label: 'Hadir', data: @json($attendanceHadir), backgroundColor: '#0F5C42', borderRadius: 6 },
                    { label: 'Alpha', data: @json($attendanceAlpha), backgroundColor: '#E11D48', borderRadius: 6 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }

    const jenjangCtx = document.getElementById('chartJenjang');
    if (jenjangCtx) {
        new Chart(jenjangCtx, {
            type: 'doughnut',
            data: {
                labels: @json($jenjangCounts->keys()->values()),
                datasets: [{ data: @json($jenjangCounts->values()), backgroundColor: ['#0F5C42', '#1D8A65', '#C6922D', '#0EA5E9'] }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    }

    const pelCtx = document.getElementById('chartPelanggaran');
    if (pelCtx) {
        new Chart(pelCtx, {
            type: 'bar',
            data: {
                labels: @json(array_keys($pelanggaranPerTingkat)),
                datasets: [{ label: 'Kasus', data: @json(array_values($pelanggaranPerTingkat)), backgroundColor: ['#10B981', '#F59E0B', '#E11D48'], borderRadius: 6 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }

    const waliCtx = document.getElementById('chartWali');
    if (waliCtx) {
        new Chart(waliCtx, {
            type: 'line',
            data: {
                labels: @json($waliAccessLabels),
                datasets: [{ label: 'Akses', data: @json($waliAccessValues), borderColor: '#0F5C42', backgroundColor: 'rgba(15,92,66,0.12)', fill: true, tension: 0.35 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }
});
</script>
@endpush
