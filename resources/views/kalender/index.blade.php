@extends('layouts.app')

@section('title', 'Kalender Kegiatan — SIPAR')
@section('page_title', 'Kalender Kegiatan Pondok')

@section('content')
<div class="px-4 lg:px-7 pt-5 space-y-5" x-data="{ editOpen: false, selDate: '', selStatus: 'Biasa', selKet: '' }">
    <div class="soft-card rounded-2xl p-4 lg:p-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-bold text-[#172621]">{{ $start->translatedFormat('F Y') }}</h2>
            <p class="text-xs text-[#52665E]">
                {{ $user->can_edit_calendar ? 'Anda memiliki izin mengubah status kalender.' : 'Mode baca saja — perubahan khusus Pengurus Putra 1.' }}
            </p>
        </div>
        <form method="GET" action="{{ route('kalender.index') }}" class="flex items-center gap-2">
            <input type="month" name="bulan" value="{{ $bulan }}" onchange="this.form.submit()" class="rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-3 py-2 text-sm">
        </form>
    </div>

    <div class="soft-card rounded-2xl p-4 lg:p-5">
        <div class="grid grid-cols-7 gap-2 text-center text-[11px] font-bold uppercase tracking-wider text-[#52665E] mb-3">
            <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
        </div>
        <div class="grid grid-cols-7 gap-2">
            @for ($i = 0; $i < $start->dayOfWeek; $i++)
                <div class="h-20 rounded-xl bg-slate-50/50"></div>
            @endfor
            @for ($d = 1; $d <= $end->day; $d++)
                @php
                    $dateStr = $start->copy()->day($d)->toDateString();
                    $entry = $entries->get($dateStr);
                    $status = $entry?->status ?? 'Biasa';
                    $ket = $entry?->keterangan ?? 'Kegiatan harian normal.';
                    $cellTone = $status === 'Libur' ? 'bg-rose-50 border-rose-200' : ($status === 'Ujian' ? 'bg-amber-50 border-amber-200' : 'bg-white border-[#E6ECE9]');
                @endphp
                <button
                    type="button"
                    @if ($user->can_edit_calendar)
                        @click="selDate = '{{ $dateStr }}'; selStatus = '{{ $status }}'; selKet = @js($ket); editOpen = true"
                    @endif
                    class="h-20 sm:h-24 rounded-xl border p-2 text-left flex flex-col justify-between transition {{ $cellTone }} {{ $user->can_edit_calendar ? 'hover:border-[#0F5C42]' : '' }}"
                >
                    <span class="text-xs font-bold tabular-nums text-[#172621]">{{ $d }}</span>
                    <div class="min-w-0">
                        <x-badge-status :status="$status" class="!text-[9px] !px-1.5 !py-0" />
                        <p class="hidden sm:block text-[10px] text-[#52665E] truncate mt-1">{{ $ket }}</p>
                    </div>
                </button>
            @endfor
        </div>
    </div>

    @if ($user->can_edit_calendar)
    <div x-show="editOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B231B]/50 backdrop-blur-xs">
        <div @click.away="editOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E6ECE9]">
            <h3 class="text-base font-bold text-[#172621] mb-1">Ubah Status Kalender</h3>
            <p class="text-xs text-[#52665E] mb-4" x-text="selDate"></p>
            <form method="POST" action="{{ route('kalender.update') }}" class="space-y-3 text-sm">
                @csrf @method('PUT')
                <input type="hidden" name="tanggal" :value="selDate">
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Status Hari</label>
                    <select name="status" x-model="selStatus" class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                        <option value="Biasa">Biasa</option>
                        <option value="Ujian">Ujian</option>
                        <option value="Libur">Libur (Bebas Alpha)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Keterangan</label>
                    <input type="text" name="keterangan" x-model="selKet" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editOpen = false" class="px-4 py-2 rounded-xl text-xs font-medium text-[#52665E]">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0F5C42] text-white text-xs font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
