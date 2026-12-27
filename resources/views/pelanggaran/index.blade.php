@extends('layouts.app')

@section('title', 'Pelanggaran — SIPAR')
@section('page_title', 'Catatan Pelanggaran')

@section('content')
<div class="px-4 lg:px-7 pt-5 space-y-5" x-data="{ open: false }">
    <div class="soft-card rounded-2xl p-4 lg:p-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-bold text-[#172621]">Pelanggaran &amp; Akumulasi Poin</h2>
            <p class="text-xs text-[#52665E]">Ambang eskalasi otomatis: 25 (SP1) &middot; 50 (SP2) &middot; 75 (Panggil Wali) &middot; 100 (Pengasuh).</p>
        </div>
        @if ($user->isPengurus())
        <button type="button" @click="open = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0F5C42] hover:bg-[#0D543C] text-white text-xs font-semibold">
            <i data-lucide="plus" class="w-4 h-4"></i> Catat Pelanggaran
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
                        <th class="px-4 py-3 text-left">Jenis Pelanggaran</th>
                        <th class="px-4 py-3 text-left">Tingkat</th>
                        <th class="px-4 py-3 text-left">Poin</th>
                        <th class="px-4 py-3 text-left">Akumulasi</th>
                        @if ($user->isPengurus())<th class="px-4 py-3 text-right">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6ECE9]">
                    @forelse ($pelanggaranList as $row)
                    @php $total = (int) ($poinTotals[$row->santri_id] ?? 0); @endphp
                    <tr>
                        <td class="px-4 py-3 text-xs tabular-nums text-[#52665E]">{{ $row->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-semibold text-[#172621]">{{ $row->santri?->nama }}</td>
                        <td class="px-4 py-3">
                            <p class="text-xs font-semibold text-[#172621]">{{ $row->jenis }}</p>
                            <p class="text-[11px] text-[#52665E]">{{ $row->catatan ?: $row->kategori }}</p>
                        </td>
                        <td class="px-4 py-3"><x-badge-status :status="$row->tingkat" /></td>
                        <td class="px-4 py-3 font-bold tabular-nums text-rose-700">+{{ $row->poin }}</td>
                        <td class="px-4 py-3 min-w-[140px]">
                            <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                <span class="tabular-nums {{ $total >= 100 ? 'text-rose-700' : 'text-[#172621]' }}">{{ $total }} / 100</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full {{ $total >= 100 ? 'bg-rose-600' : ($total >= 50 ? 'bg-amber-500' : 'bg-[#0F5C42]') }}" style="width: {{ min(100, $total) }}%"></div>
                            </div>
                        </td>
                        @if ($user->isPengurus())
                        <td class="px-4 py-3 text-right">
                            <button type="button" @click="window.siparConfirm({ title: 'Hapus Pelanggaran?', desc: 'Catatan ini akan dihapus dari akumulasi poin.', action: @js(route('pelanggaran.destroy', $row->id)), method: 'DELETE' })" class="px-2.5 py-1 rounded-lg bg-rose-50 text-[#B9382C] text-[11px] font-semibold">Hapus</button>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-sm text-[#52665E]">Belum ada catatan pelanggaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-[#E6ECE9]">{{ $pelanggaranList->links() }}</div>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B231B]/50 backdrop-blur-xs">
        <div @click.away="open = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E6ECE9]">
            <h3 class="text-base font-bold text-[#172621] mb-4">Catat Pelanggaran Santri</h3>
            <form method="POST" action="{{ route('pelanggaran.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Santri</label>
                    <select name="santri_id" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                        @foreach ($santriList as $s)<option value="{{ $s->id }}">{{ $s->nama }} (Kamar {{ $s->kamar }})</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Jenis Pelanggaran (12 Master)</label>
                    <select name="master_id" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                        @foreach ($masterList as $m)
                            <option value="{{ $m->id }}">[{{ $m->tingkat }} · +{{ $m->poin }}] {{ $m->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Catatan (Opsional)</label>
                    <textarea name="catatan" rows="2" class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false" class="px-4 py-2 rounded-xl text-xs font-medium text-[#52665E]">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0F5C42] text-white text-xs font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
