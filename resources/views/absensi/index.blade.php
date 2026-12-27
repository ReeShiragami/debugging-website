@extends('layouts.app')

@section('title', 'Absensi Barcode/QR — SIPAR')
@section('page_title', 'Absensi Barcode / QR Code')

@section('content')
<div class="px-4 lg:px-7 pt-5 space-y-5" x-data="{ tab: '{{ $activeKegiatan?->metode === 'manual' ? 'manual' : 'scan' }}' }">
    {{-- Header Filter Sesi --}}
    <div class="soft-card rounded-2xl p-4 lg:p-5 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <form method="GET" action="{{ route('absensi.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-semibold text-[#52665E] mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()" class="rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-3 py-2 text-sm focus:border-[#0F5C42] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#52665E] mb-1">Kegiatan Harian</label>
                <select name="kegiatan_id" onchange="this.form.submit()" class="rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-3 py-2 text-sm focus:border-[#0F5C42] focus:outline-none">
                    @foreach ($kegiatanList as $k)
                        <option value="{{ $k->id }}" @selected($k->id === $kegiatanId)>
                            {{ $k->nama }} ({{ substr($k->waktu, 0, 5) }}){{ $k->metode === 'manual' ? ' · Manual' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <x-badge-status :status="$kalenderDay?->status ?? 'Biasa'" />
        </form>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('absensi.cards') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-[#D6E1DC] bg-white hover:bg-[#F8FAF9] text-xs font-semibold text-[#0F5C42] transition">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Cetak Kartu CR80
            </a>
            @if ($user->isPengurus())
            <form method="POST" action="{{ route('absensi.close') }}">
                @csrf
                <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                <input type="hidden" name="kegiatan_id" value="{{ $kegiatanId }}">
                <button type="submit" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#0F5C42] hover:bg-[#0D543C] text-white text-xs font-semibold transition">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                    Tutup Sesi
                </button>
            </form>
            @endif
        </div>
    </div>

    {{-- Ringkasan Sesi --}}
    <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5">
        @foreach ([
            ['label' => 'Hadir', 'val' => $summary['hadir'], 'tone' => 'text-emerald-700'],
            ['label' => 'Sakit', 'val' => $summary['sakit'], 'tone' => 'text-amber-700'],
            ['label' => 'Izin', 'val' => $summary['izin'], 'tone' => 'text-sky-700'],
            ['label' => 'Dispensasi', 'val' => $summary['dispensasi'], 'tone' => 'text-teal-700'],
            ['label' => 'Pulang', 'val' => $summary['pulang'], 'tone' => 'text-indigo-700'],
            ['label' => 'Alpha', 'val' => $summary['alpha'], 'tone' => 'text-rose-700'],
        ] as $st)
        <div class="soft-card rounded-2xl p-3 text-center">
            <p class="text-[11px] font-semibold text-[#52665E]">{{ $st['label'] }}</p>
            <p class="text-xl font-extrabold tabular-nums {{ $st['tone'] }}">{{ $st['val'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Tab Switcher --}}
    <div class="inline-flex p-1 rounded-xl bg-white border border-[#E6ECE9]">
        <button type="button" @click="tab = 'scan'" :class="tab === 'scan' ? 'bg-[#0F5C42] text-white shadow-xs' : 'text-[#52665E]'" class="px-4 py-2 rounded-lg text-xs font-semibold transition">
            Scan Barcode / QR
        </button>
        <button type="button" @click="tab = 'manual'" :class="tab === 'manual' ? 'bg-[#0F5C42] text-white shadow-xs' : 'text-[#52665E]'" class="px-4 py-2 rounded-lg text-xs font-semibold transition">
            Input Manual
        </button>
    </div>

    {{-- Panel Scan Cepat --}}
    <div x-show="tab === 'scan'" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-5 soft-card rounded-2xl p-5 space-y-4">
            <div class="relative rounded-2xl emerald-hero islamic-pattern h-52 overflow-hidden flex flex-col items-center justify-center text-white p-4">
                <div class="w-44 h-44 border-2 border-white/40 rounded-2xl relative overflow-hidden flex items-center justify-center">
                    <i data-lucide="qr-code" class="w-20 h-20 text-white/30"></i>
                    <div class="absolute inset-x-2 top-2 h-0.5 bg-[#FCF6E8] shadow-[0_0_10px_#C6922D] animate-scan-line"></div>
                </div>
                <p class="text-xs text-emerald-100 mt-3">Arahkan USB scanner / ketik kode kartu santri</p>
            </div>

            @if ($user->isPengurus())
            <form method="POST" action="{{ route('absensi.scan') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                <input type="hidden" name="kegiatan_id" value="{{ $kegiatanId }}">
                <div class="flex gap-2">
                    <input
                        type="text"
                        name="kode_kartu"
                        placeholder="AR-PA-0001-44"
                        autofocus
                        required
                        class="flex-1 rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-3.5 py-2.5 text-sm font-mono uppercase focus:border-[#0F5C42] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F5C42]/15"
                    >
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0F5C42] hover:bg-[#0D543C] text-white text-sm font-bold transition">
                        Scan
                    </button>
                </div>
            </form>
            @endif

            @if (session('scan_feedback'))
                @php $fb = session('scan_feedback'); @endphp
                <div class="rounded-2xl p-4 border {{ $fb['outcome'] === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : ($fb['outcome'] === 'duplicate' || $fb['outcome'] === 'pulang' ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-rose-50 border-rose-200 text-rose-900') }}">
                    <p class="text-xs font-extrabold uppercase tracking-wider">{{ $fb['outcome'] === 'success' ? 'Berhasil' : ($fb['outcome'] === 'duplicate' ? 'Sudah Tercatat' : 'Peringatan') }}</p>
                    <p class="text-sm font-semibold mt-1">{{ $fb['message'] }}</p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-7 soft-card rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E6ECE9] flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#172621]">Daftar Kehadiran ({{ $activeKegiatan?->short_nama }})</h2>
                <span class="text-xs text-[#52665E]">Belum tercatat: <strong class="tabular-nums">{{ $summary['belum'] }}</strong></span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#F8FAF9] text-[11px] uppercase tracking-wider text-[#52665E]">
                        <tr>
                            <th class="px-4 py-3 text-left">Santri</th>
                            <th class="px-4 py-3 text-left">Kamar</th>
                            <th class="px-4 py-3 text-left">Kode Kartu</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E6ECE9]">
                        @foreach ($santriList as $s)
                            @php
                                $rec = $records->get($s->id);
                                $isPulang = in_array($s->id, $pulangIds, true);
                                $stLabel = $rec?->status ?? ($isPulang ? 'Pulang' : 'Belum');
                            @endphp
                            <tr class="hover:bg-[#F8FAF9]/60">
                                <td class="px-4 py-3 font-semibold text-[#172621]">{{ $s->nama }}</td>
                                <td class="px-4 py-3 text-[#52665E] tabular-nums">{{ $s->kamar }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-[#52665E]">{{ $s->kode_kartu }}</td>
                                <td class="px-4 py-3"><x-badge-status :status="$stLabel" /></td>
                                <td class="px-4 py-3 text-xs text-[#52665E] tabular-nums">{{ $rec?->waktu_scan ? substr($rec->waktu_scan, 0, 5) : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Panel Input Manual --}}
    <div x-show="tab === 'manual'" x-cloak class="soft-card rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E6ECE9]">
            <h2 class="text-sm font-bold text-[#172621]">Input Manual Absensi — {{ $activeKegiatan?->nama }}</h2>
            <p class="text-xs text-[#52665E]">Digunakan khusus Diniyah atau cadangan bila kartu tertinggal/rusak.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F8FAF9] text-[11px] uppercase tracking-wider text-[#52665E]">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama Santri</th>
                        <th class="px-4 py-3 text-left">Jenjang / Kamar</th>
                        <th class="px-4 py-3 text-left">Status Saat Ini</th>
                        <th class="px-4 py-3 text-left">Ubah Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6ECE9]">
                    @foreach ($santriList as $s)
                        @php $rec = $records->get($s->id); @endphp
                        <tr>
                            <td class="px-4 py-3 font-semibold text-[#172621]">{{ $s->nama }}</td>
                            <td class="px-4 py-3 text-xs text-[#52665E]">{{ $s->jenjang }} &middot; Kamar {{ $s->kamar }}</td>
                            <td class="px-4 py-3"><x-badge-status :status="$rec?->status ?? 'Belum'" /></td>
                            <td class="px-4 py-3">
                                @if ($user->isPengurus())
                                <form method="POST" action="{{ route('absensi.manual') }}" class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="santri_id" value="{{ $s->id }}">
                                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                    <input type="hidden" name="kegiatan_id" value="{{ $kegiatanId }}">
                                    <select name="status" class="rounded-lg border border-[#D6E1DC] bg-[#F8FAF9] px-2.5 py-1.5 text-xs focus:border-[#0F5C42] focus:outline-none">
                                        @foreach (['Hadir', 'Sakit', 'Izin', 'Dispensasi', 'Pulang', 'Alpha'] as $opt)
                                            <option value="{{ $opt }}" @selected($rec?->status === $opt)>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#0F5C42] text-white text-xs font-semibold hover:bg-[#0D543C]">Simpan</button>
                                </form>
                                @else
                                <span class="text-xs text-[#52665E]">Hanya baca</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
