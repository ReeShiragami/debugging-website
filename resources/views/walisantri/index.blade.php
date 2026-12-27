@extends('layouts.app')

@section('title', 'Portal Walisantri — SIPAR')

@section('content')
<div class="max-w-lg mx-auto min-h-screen bg-[#F4F7F6]">
    <div class="emerald-hero islamic-pattern text-white px-5 pt-6 pb-14 rounded-b-[28px]">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <x-brand-mark size="sm" />
                <div class="min-w-0">
                    <p class="text-[11px] text-emerald-100/85">Portal Walisantri</p>
                    <p class="text-sm font-bold truncate">{{ $user->name }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-xl border border-white/25 bg-white/10 text-xs font-semibold">Keluar</button>
            </form>
        </div>
        @if ($santri)
        <div class="mt-4">
            <h1 class="text-xl font-extrabold">{{ $santri->nama }}</h1>
            <p class="text-xs text-emerald-100/90 mt-0.5">{{ $santri->jenjang }} &middot; Kelas {{ $santri->kelas_diniyah }} &middot; Kamar {{ $santri->kamar }}</p>
        </div>
        @endif
    </div>

    <div class="px-4 -mt-8 relative z-10 space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <div class="soft-card-lg rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-[#52665E]">Saldo Tabungan</p>
                <p class="text-lg font-extrabold tabular-nums text-[#0F5C42] mt-1">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
            </div>
            <div class="soft-card-lg rounded-2xl p-4">
                <p class="text-[11px] font-semibold text-[#52665E]">Poin Pelanggaran</p>
                <p class="text-lg font-extrabold tabular-nums {{ $totalPoin >= 50 ? 'text-rose-700' : 'text-[#172621]' }} mt-1">{{ $totalPoin }} poin</p>
            </div>
        </div>

        @if ($perpulanganActive)
        <div class="rounded-2xl bg-sky-50 border border-sky-200 p-4">
            <p class="text-xs font-bold text-sky-900">Status Perpulangan</p>
            <p class="text-xs text-sky-800 mt-1">{{ $perpulanganActive->status }} — rencana kembali {{ $perpulanganActive->rencana_kembali->format('d/m/Y') }}.</p>
        </div>
        @endif

        <div class="soft-card rounded-2xl p-4 space-y-2.5">
            <h2 class="text-sm font-bold text-[#172621]">Absensi Hari Ini</h2>
            @forelse ($absensiToday as $a)
            <div class="flex items-center justify-between py-1.5 border-b last:border-b-0 border-[#E6ECE9]">
                <span class="text-xs font-medium text-[#172621]">{{ $a->kegiatan?->nama ?? $a->kegiatan_id }}</span>
                <x-badge-status :status="$a->status" />
            </div>
            @empty
            <p class="text-xs text-[#52665E]">Belum ada catatan absensi hari ini.</p>
            @endforelse
        </div>

        <div class="soft-card rounded-2xl p-4 space-y-2.5">
            <h2 class="text-sm font-bold text-[#172621]">Mutasi Tabungan Terakhir</h2>
            @forelse ($tabunganRecent as $tx)
            <div class="flex items-center justify-between py-1.5 border-b last:border-b-0 border-[#E6ECE9]">
                <div>
                    <p class="text-xs font-semibold text-[#172621]">{{ $tx->jenis }}</p>
                    <p class="text-[11px] text-[#52665E]">{{ $tx->tanggal->format('d/m/Y') }}</p>
                </div>
                <span class="text-xs font-bold tabular-nums {{ $tx->jenis === 'Setor' ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $tx->jenis === 'Setor' ? '+' : '-' }}Rp {{ number_format($tx->jumlah, 0, ',', '.') }}
                </span>
            </div>
            @empty
            <p class="text-xs text-[#52665E]">Belum ada mutasi tabungan.</p>
            @endforelse
        </div>

        <div class="soft-card rounded-2xl p-4 space-y-2.5">
            <h2 class="text-sm font-bold text-[#172621]">Riwayat Pelanggaran</h2>
            @forelse ($riwayatPelanggaran as $p)
            <div class="flex items-center justify-between py-1.5 border-b last:border-b-0 border-[#E6ECE9]">
                <div>
                    <p class="text-xs font-semibold text-[#172621]">{{ $p->jenis }}</p>
                    <p class="text-[11px] text-[#52665E]">{{ $p->tanggal->format('d/m/Y') }}</p>
                </div>
                <x-badge-status :status="$p->tingkat" />
            </div>
            @empty
            <p class="text-xs text-emerald-700 font-medium">Alhamdulillah, belum ada catatan pelanggaran.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
