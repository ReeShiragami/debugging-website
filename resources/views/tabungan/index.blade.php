@extends('layouts.app')

@section('title', 'Tabungan Santri — SIPAR')
@section('page_title', 'Tabungan Santri')

@section('content')
<div class="px-4 lg:px-7 pt-5 space-y-5" x-data="{ open: false, jenis: 'Setor' }">
    <div class="emerald-hero islamic-pattern rounded-2xl p-5 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs text-emerald-100/85">Total Saldo Tabungan {{ $user->scopeLabel() }}</p>
            <p class="text-3xl font-extrabold tabular-nums mt-1">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</p>
        </div>
        @if ($user->isPengurus())
        <div class="flex items-center gap-2">
            <button type="button" @click="jenis = 'Setor'; open = true" class="px-4 py-2.5 rounded-xl bg-white text-[#0B4330] text-xs font-bold hover:bg-emerald-50">+ Setor</button>
            <button type="button" @click="jenis = 'Tarik'; open = true" class="px-4 py-2.5 rounded-xl bg-[#B9382C] text-white text-xs font-bold hover:bg-[#9E2E24]">- Tarik</button>
        </div>
        @endif
    </div>

    <div class="soft-card rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E6ECE9]">
            <h2 class="text-sm font-bold text-[#172621]">Riwayat Mutasi Tabungan (Anti-Minus)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F8FAF9] text-[11px] uppercase tracking-wider text-[#52665E]">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Santri</th>
                        <th class="px-4 py-3 text-left">Jenis</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                        <th class="px-4 py-3 text-right">Saldo Setelah</th>
                        <th class="px-4 py-3 text-left">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6ECE9]">
                    @forelse ($txList as $tx)
                    <tr>
                        <td class="px-4 py-3 text-xs tabular-nums text-[#52665E]">{{ $tx->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-semibold text-[#172621]">{{ $tx->santri?->nama }}</td>
                        <td class="px-4 py-3"><x-badge-status :status="$tx->jenis" /></td>
                        <td class="px-4 py-3 text-right font-bold tabular-nums {{ $tx->jenis === 'Setor' ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ $tx->jenis === 'Setor' ? '+' : '-' }}Rp {{ number_format($tx->jumlah, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right tabular-nums text-[#172621] font-semibold">Rp {{ number_format($tx->saldo_setelahnya, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-xs text-[#52665E]">{{ $tx->catatan ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-[#52665E]">Belum ada transaksi tabungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-[#E6ECE9]">{{ $txList->links() }}</div>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B231B]/50 backdrop-blur-xs">
        <div @click.away="open = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E6ECE9]">
            <h3 class="text-base font-bold text-[#172621] mb-4" x-text="jenis === 'Setor' ? 'Setor Tabungan Santri' : 'Tarik Tabungan Santri'"></h3>
            <form method="POST" action="{{ route('tabungan.store') }}" class="space-y-3 text-sm">
                @csrf
                <input type="hidden" name="jenis" :value="jenis">
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Santri</label>
                    <select name="santri_id" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                        @foreach ($santriList as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} — Saldo: Rp {{ number_format($saldoMap[$s->id] ?? 0, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#52665E] mb-1">Nominal (Rp)</label>
                        <input type="number" name="jumlah" min="1000" step="1000" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2 tabular-nums">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#52665E] mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Catatan (Opsional)</label>
                    <input type="text" name="catatan" class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false" class="px-4 py-2 rounded-xl text-xs font-medium text-[#52665E]">Batal</button>
                    <button type="submit" :class="jenis === 'Setor' ? 'bg-[#0F5C42]' : 'bg-[#B9382C]'" class="px-5 py-2 rounded-xl text-white text-xs font-bold" x-text="'Simpan ' + jenis"></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
