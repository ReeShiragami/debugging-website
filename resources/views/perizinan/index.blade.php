@extends('layouts.app')

@section('title', 'Perizinan — SIPAR')
@section('page_title', 'Perizinan Santri')

@section('content')
<div class="px-4 lg:px-7 pt-5 space-y-5" x-data="{ open: false }">
    <div class="soft-card rounded-2xl p-4 lg:p-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-bold text-[#172621]">Daftar Perizinan</h2>
            <p class="text-xs text-[#52665E]">Setiap izin tersimpan otomatis tersinkron ke tabel Absensi.</p>
        </div>
        @if ($user->isPengurus())
        <button type="button" @click="open = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0F5C42] hover:bg-[#0D543C] text-white text-xs font-semibold">
            <i data-lucide="plus" class="w-4 h-4"></i> Input Izin
        </button>
        @endif
    </div>

    <div class="soft-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F8FAF9] text-[11px] uppercase tracking-wider text-[#52665E]">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Santri</th>
                        <th class="px-4 py-3 text-left">Kegiatan</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Keterangan</th>
                        @if ($user->isPengurus())<th class="px-4 py-3 text-right">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6ECE9]">
                    @forelse ($perizinanList as $row)
                    <tr>
                        <td class="px-4 py-3 tabular-nums text-xs text-[#52665E]">{{ $row->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-semibold text-[#172621]">{{ $row->santri?->nama }}</td>
                        <td class="px-4 py-3 text-xs text-[#52665E]">{{ $row->kegiatan_id === 'semua' ? 'Semua Kegiatan' : ($row->kegiatan?->short_nama ?? $row->kegiatan_id) }}</td>
                        <td class="px-4 py-3"><x-badge-status :status="$row->status" /></td>
                        <td class="px-4 py-3 text-xs text-[#52665E]">{{ $row->keterangan }}</td>
                        @if ($user->isPengurus())
                        <td class="px-4 py-3 text-right">
                            <button type="button" @click="window.siparConfirm({ title: 'Hapus Izin?', desc: 'Catatan perizinan akan dihapus.', action: @js(route('perizinan.destroy', $row->id)), method: 'DELETE' })" class="px-2.5 py-1 rounded-lg bg-rose-50 text-[#B9382C] text-[11px] font-semibold">Hapus</button>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-[#52665E]">Belum ada data perizinan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-[#E6ECE9]">{{ $perizinanList->links() }}</div>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B231B]/50 backdrop-blur-xs">
        <div @click.away="open = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E6ECE9]">
            <h3 class="text-base font-bold text-[#172621] mb-4">Input Perizinan Santri</h3>
            <form method="POST" action="{{ route('perizinan.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Santri</label>
                    <select name="santri_id" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                        @foreach ($santriList as $s)<option value="{{ $s->id }}">{{ $s->nama }} (Kamar {{ $s->kamar }})</option>@endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#52665E] mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#52665E] mb-1">Status</label>
                        <select name="status" class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                            <option value="Sakit">Sakit</option>
                            <option value="Izin">Izin</option>
                            <option value="Dispensasi">Dispensasi</option>
                            <option value="Alpha">Alpha</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Kegiatan</label>
                    <select name="kegiatan_id" class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                        <option value="semua">Semua Kegiatan Hari Ini</option>
                        @foreach ($kegiatanList as $k)<option value="{{ $k->id }}">{{ $k->nama }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Keterangan</label>
                    <textarea name="keterangan" rows="2" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2" placeholder="Alasan izin atau keterangan sakit..."></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false" class="px-4 py-2 rounded-xl text-xs font-medium text-[#52665E]">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0F5C42] text-white text-xs font-bold">Simpan Izin</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
