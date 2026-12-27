@extends('layouts.app')

@section('title', 'Perpulangan — SIPAR')
@section('page_title', 'Perpulangan Santri')

@section('content')
<div class="px-4 lg:px-7 pt-5 space-y-5" x-data="{ open: false }">
    <div class="soft-card rounded-2xl p-4 lg:p-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-bold text-[#172621]">Daftar Perpulangan</h2>
            <p class="text-xs text-[#52665E]">Wajib konfirmasi sowan dan otomatis mendeteksi keterlambatan saat kembali.</p>
        </div>
        @if ($user->isPengurus())
        <button type="button" @click="open = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0F5C42] hover:bg-[#0D543C] text-white text-xs font-semibold">
            <i data-lucide="plus" class="w-4 h-4"></i> Input Pulang
        </button>
        @endif
    </div>

    <div class="soft-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F8FAF9] text-[11px] uppercase tracking-wider text-[#52665E]">
                    <tr>
                        <th class="px-4 py-3 text-left">Santri</th>
                        <th class="px-4 py-3 text-left">Tgl Pulang</th>
                        <th class="px-4 py-3 text-left">Rencana Kembali</th>
                        <th class="px-4 py-3 text-left">Keperluan</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        @if ($user->isPengurus())<th class="px-4 py-3 text-right">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6ECE9]">
                    @forelse ($perpulanganList as $row)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-[#172621]">{{ $row->santri?->nama }}</td>
                        <td class="px-4 py-3 text-xs tabular-nums text-[#52665E]">{{ $row->tanggal_pulang->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-xs tabular-nums text-[#52665E]">{{ $row->rencana_kembali->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-xs text-[#52665E]">{{ $row->keperluan }}</td>
                        <td class="px-4 py-3"><x-badge-status :status="$row->status" /></td>
                        @if ($user->isPengurus())
                        <td class="px-4 py-3 text-right">
                            @if (in_array($row->status, ['Sedang pulang', 'Terlambat'], true))
                            <form method="POST" action="{{ route('perpulangan.return', $row->id) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#0F5C42] text-white text-[11px] font-semibold hover:bg-[#0D543C]">Tandai Kembali</button>
                            </form>
                            @else
                            <span class="text-xs text-[#52665E]">Selesai</span>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-[#52665E]">Belum ada catatan perpulangan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-[#E6ECE9]">{{ $perpulanganList->links() }}</div>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B231B]/50 backdrop-blur-xs">
        <div @click.away="open = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E6ECE9]">
            <h3 class="text-base font-bold text-[#172621] mb-4">Input Perpulangan Baru</h3>
            <form method="POST" action="{{ route('perpulangan.store') }}" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Santri</label>
                    <select name="santri_id" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                        @foreach ($santriList as $s)<option value="{{ $s->id }}">{{ $s->nama }} (Kamar {{ $s->kamar }})</option>@endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#52665E] mb-1">Tgl Pulang</label>
                        <input type="date" name="tanggal_pulang" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#52665E] mb-1">Rencana Kembali</label>
                        <input type="date" name="rencana_kembali" value="{{ date('Y-m-d', strtotime('+3 days')) }}" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Keperluan</label>
                    <textarea name="keperluan" rows="2" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Foto Bukti / Surat (Opsional)</label>
                    <input type="file" name="bukti_foto" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-[#52665E]">
                </div>
                <label class="flex items-start gap-2 rounded-xl bg-[#FCF6E8] border border-[#EED9A4] p-3 text-xs font-semibold text-[#7A5410]">
                    <input type="checkbox" name="sudah_sowan" value="1" required class="mt-0.5 rounded border-[#C6922D] text-[#0F5C42]">
                    <span>Saya mengonfirmasi santri sudah sowan kepada Pengasuh / Pengurus.</span>
                </label>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false" class="px-4 py-2 rounded-xl text-xs font-medium text-[#52665E]">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0F5C42] text-white text-xs font-bold">Simpan Pulang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
