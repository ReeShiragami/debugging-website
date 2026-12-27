@extends('layouts.app')

@section('title', 'Laporan Bulanan — SIPAR')
@section('page_title', 'Laporan Bulanan Santri')

@section('content')
<div class="px-4 lg:px-7 pt-5 space-y-5">
    <div class="no-print soft-card rounded-2xl p-4 lg:p-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('laporan.index') }}" class="flex items-center gap-3">
            <label class="text-xs font-semibold text-[#52665E]">Periode Bulan</label>
            <input type="month" name="bulan" value="{{ $bulan }}" onchange="this.form.submit()" class="rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-3 py-2 text-sm">
        </form>
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0F5C42] text-white text-xs font-semibold hover:bg-[#0D543C]">
            <i data-lucide="printer" class="w-4 h-4"></i> Cetak Laporan
        </button>
    </div>

    <div class="print-sheet soft-card rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E6ECE9]">
            <h2 class="text-base font-bold text-[#172621]">Rekap Bulanan {{ $start->translatedFormat('F Y') }}</h2>
            <p class="text-xs text-[#52665E]">Pondok Pesantren Abu Dzarrin Al Ridlwan &middot; Absensi, Perpulangan, Pelanggaran &amp; Tabungan.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F8FAF9] text-[11px] uppercase tracking-wider text-[#52665E]">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama Santri</th>
                        <th class="px-4 py-3 text-left">Kamar</th>
                        <th class="px-4 py-3 text-center">Hadir</th>
                        <th class="px-4 py-3 text-center">Sakit</th>
                        <th class="px-4 py-3 text-center">Izin</th>
                        <th class="px-4 py-3 text-center">Alpha</th>
                        <th class="px-4 py-3 text-center">Pulang</th>
                        <th class="px-4 py-3 text-center">Poin</th>
                        <th class="px-4 py-3 text-right">Saldo Tabungan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6ECE9]">
                    @foreach ($rows as $r)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-[#172621]">{{ $r['santri']->nama }}</td>
                        <td class="px-4 py-3 text-xs tabular-nums text-[#52665E]">{{ $r['santri']->kamar }}</td>
                        <td class="px-4 py-3 text-center tabular-nums font-semibold text-emerald-700">{{ $r['hadir'] }}</td>
                        <td class="px-4 py-3 text-center tabular-nums text-amber-700">{{ $r['sakit'] }}</td>
                        <td class="px-4 py-3 text-center tabular-nums text-sky-700">{{ $r['izin'] }}</td>
                        <td class="px-4 py-3 text-center tabular-nums font-semibold text-rose-700">{{ $r['alpha'] }}</td>
                        <td class="px-4 py-3 text-center tabular-nums text-[#52665E]">{{ $r['perpulangan'] }}</td>
                        <td class="px-4 py-3 text-center tabular-nums font-semibold {{ $r['poin'] >= 50 ? 'text-rose-700' : 'text-[#172621]' }}">{{ $r['poin'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums font-semibold text-[#172621]">Rp {{ number_format($r['saldo'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
