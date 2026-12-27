@extends('layouts.app')

@section('title', 'Cetak Kartu CR80 — SIPAR')
@section('page_title', 'Cetak Kartu Santri CR80')

@section('content')
<div class="px-4 lg:px-7 pt-5 space-y-5">
    <div class="no-print soft-card rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-sm font-bold text-[#172621]">Pratinjau Kartu Identitas Santri (CR80 · 85.6 × 54 mm)</h2>
            <p class="text-xs text-[#52665E]">Siap dicetak langsung pada printer kartu PVC atau kertas A4.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('absensi.index') }}" class="px-3.5 py-2 rounded-xl border border-[#D6E1DC] text-xs font-semibold text-[#52665E] hover:bg-slate-50">Kembali</a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0F5C42] text-white text-xs font-semibold hover:bg-[#0D543C]">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Cetak Semua Kartu
            </button>
        </div>
    </div>

    <div class="print-sheet grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach ($santriList as $s)
        <div class="rounded-2xl overflow-hidden border border-[#D6E1DC] bg-white shadow-sm break-inside-avoid">
            <div class="emerald-hero islamic-pattern text-white px-4 py-3 flex items-center gap-2.5">
                <x-brand-mark size="sm" />
                <div class="min-w-0">
                    <p class="text-[11px] font-extrabold leading-tight truncate">PONPES ABU DZARRIN AL RIDLWAN</p>
                    <p class="text-[9px] text-emerald-100/85">Kendal, Dander, Bojonegoro &middot; Kartu {{ ucfirst($s->gender) }}</p>
                </div>
            </div>
            <div class="p-4 flex items-center justify-between gap-3">
                <div class="min-w-0 space-y-1">
                    <p class="text-sm font-extrabold text-[#172621] truncate">{{ $s->nama }}</p>
                    <p class="text-[11px] text-[#52665E]">{{ $s->jenjang }} &middot; Kelas {{ $s->kelas_diniyah }}</p>
                    <p class="text-[11px] text-[#52665E]">Kamar <strong class="text-[#172621]">{{ $s->kamar }}</strong></p>
                    <p class="font-mono text-xs font-bold text-[#0F5C42] pt-1">{{ $s->kode_kartu }}</p>
                </div>
                <div class="w-20 h-20 rounded-xl border border-[#E6ECE9] bg-white p-1.5 flex items-center justify-center shrink-0" title="QR Code {{ $s->kode_kartu }}">
                    <img
                        src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ urlencode($s->kode_kartu) }}"
                        alt="QR {{ $s->kode_kartu }}"
                        class="w-full h-full object-contain"
                    />
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
