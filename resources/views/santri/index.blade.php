@extends('layouts.app')

@section('title', 'Data Santri — SIPAR')
@section('page_title', 'Data Santri')

@section('content')
<div class="px-4 lg:px-7 pt-5 space-y-5" x-data="{ addOpen: false }">
    <div class="soft-card rounded-2xl p-4 lg:p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#172621]">Daftar Santri {{ $user->scopeLabel() }}</h2>
                <p class="text-xs text-[#52665E]">Data terisolasi otomatis sesuai peran akun di server.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('santri.export') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-[#D6E1DC] bg-white hover:bg-[#F8FAF9] text-xs font-semibold text-[#0F5C42]">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Export CSV
                </a>
                <a href="{{ route('absensi.cards') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-[#D6E1DC] bg-white hover:bg-[#F8FAF9] text-xs font-semibold text-[#0F5C42]">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    Cetak Kartu
                </a>
                @if ($user->isPengurus())
                <button type="button" @click="addOpen = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0F5C42] hover:bg-[#0D543C] text-white text-xs font-semibold">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Santri
                </button>
                @endif
            </div>
        </div>

        <form method="GET" action="{{ route('santri.index') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode kartu, kamar, desa..." class="flex-1 min-w-[200px] rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-3.5 py-2 text-sm focus:border-[#0F5C42] focus:outline-none">
            <select name="jenjang" class="rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-3 py-2 text-sm focus:border-[#0F5C42] focus:outline-none">
                <option value="">Semua Jenjang</option>
                @foreach (['Ibtidaiyah', 'Tsanawiyah', 'Aliyah', 'Tahfidz'] as $j)
                    <option value="{{ $j }}" @selected(request('jenjang') === $j)>{{ $j }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-3 py-2 text-sm focus:border-[#0F5C42] focus:outline-none">
                <option value="Aktif" @selected($statusFilter === 'Aktif')>Aktif</option>
                <option value="Alumni" @selected($statusFilter === 'Alumni')>Alumni</option>
                <option value="Semua" @selected($statusFilter === 'Semua')>Semua Status</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#0F5C42] text-white text-xs font-semibold">Filter</button>
            <a href="{{ route('santri.index') }}" class="px-3 py-2 rounded-xl text-xs font-medium text-[#52665E] hover:bg-slate-100">Reset</a>
        </form>
    </div>

    <div class="soft-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F8FAF9] text-[11px] uppercase tracking-wider text-[#52665E]">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode Kartu</th>
                        <th class="px-4 py-3 text-left">Nama Santri</th>
                        <th class="px-4 py-3 text-left">Jenjang</th>
                        <th class="px-4 py-3 text-left">Diniyah / Kamar</th>
                        <th class="px-4 py-3 text-left">Alamat</th>
                        <th class="px-4 py-3 text-left">Wali</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        @if ($user->isPengurus())
                        <th class="px-4 py-3 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6ECE9]">
                    @forelse ($santriList as $s)
                    <tr class="hover:bg-[#F8FAF9]/60">
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-[#0F5C42]">{{ $s->kode_kartu }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[#172621]">{{ $s->nama }}</p>
                            @if ($s->is_tahfidz)
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#FCF6E8] text-[#9A6E1B]">Tahfidz</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-[#52665E]">{{ $s->jenjang }}</td>
                        <td class="px-4 py-3 text-xs text-[#52665E]">{{ $s->kelas_diniyah }} &middot; Kamar {{ $s->kamar }}</td>
                        <td class="px-4 py-3 text-xs text-[#52665E]">{{ $s->desa }}, {{ $s->kecamatan }}</td>
                        <td class="px-4 py-3 text-xs">
                            <p class="font-medium text-[#172621]">{{ $s->nama_wali }}</p>
                            <p class="text-[#52665E] tabular-nums">{{ $s->telepon_wali }}</p>
                        </td>
                        <td class="px-4 py-3"><x-badge-status :status="$s->status" /></td>
                        @if ($user->isPengurus())
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <form method="POST" action="{{ route('santri.alumni', $s->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg border border-[#D6E1DC] text-[11px] font-semibold text-[#0F5C42] hover:bg-[#EAF3EF]">
                                        {{ $s->status === 'Aktif' ? 'Alumni' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <button
                                    type="button"
                                    @click="window.siparConfirm({ title: 'Hapus Santri?', desc: @js('Data ' . $s->nama . ' beserta riwayat terkait akan dihapus.'), action: @js(route('santri.destroy', $s->id)), method: 'DELETE' })"
                                    class="px-2.5 py-1 rounded-lg bg-rose-50 text-[#B9382C] text-[11px] font-semibold hover:bg-rose-100"
                                >Hapus</button>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-sm text-[#52665E]">Tidak ada data santri yang cocok dengan filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-[#E6ECE9]">
            {{ $santriList->links() }}
        </div>
    </div>

    {{-- Modal Tambah Santri --}}
    <div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B231B]/50 backdrop-blur-xs">
        <div @click.away="addOpen = false" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl border border-[#E6ECE9] max-h-[90vh] overflow-y-auto">
            <h3 class="text-base font-bold text-[#172621] mb-4">Tambah Santri Baru</h3>
            <form method="POST" action="{{ route('santri.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Asrama / Gender</label>
                    <select name="gender" class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                        @if ($user->gender_scope === 'putra')
                            <option value="putra">Putra</option>
                        @elseif ($user->gender_scope === 'putri')
                            <option value="putri">Putri</option>
                        @else
                            <option value="putra">Putra</option>
                            <option value="putri">Putri</option>
                        @endif
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Jenjang</label>
                    <select name="jenjang" class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                        @foreach (['Ibtidaiyah', 'Tsanawiyah', 'Aliyah', 'Tahfidz'] as $j)
                            <option value="{{ $j }}">{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Kelas Diniyah</label>
                    <input type="text" name="kelas_diniyah" placeholder="mis. 2A" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Kamar</label>
                    <input type="text" name="kamar" placeholder="mis. 102" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Tahun Masuk</label>
                    <input type="text" name="tahun_masuk" value="2026" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Desa</label>
                    <input type="text" name="desa" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Kecamatan</label>
                    <input type="text" name="kecamatan" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Nama Wali</label>
                    <input type="text" name="nama_wali" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Telepon Wali</label>
                    <input type="text" name="telepon_wali" required class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1">Kategori</label>
                    <select name="kategori" class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2">
                        <option value="Reguler">Reguler</option>
                        <option value="Khodam">Khodam</option>
                    </select>
                </div>
                <label class="flex items-center gap-2 pt-5 text-xs font-semibold text-[#172621]">
                    <input type="checkbox" name="is_tahfidz" value="1" class="rounded border-[#D6E1DC] text-[#0F5C42]">
                    Program Tahfidz
                </label>
                <div class="sm:col-span-2 flex justify-end gap-2 pt-3 border-t border-[#E6ECE9]">
                    <button type="button" @click="addOpen = false" class="px-4 py-2 rounded-xl text-xs font-medium text-[#52665E] hover:bg-slate-100">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0F5C42] text-white text-xs font-bold hover:bg-[#0D543C]">Simpan Santri</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
