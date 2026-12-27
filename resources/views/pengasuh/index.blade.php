@extends('layouts.app')

@section('title', 'Portal Pengasuh — SIPAR')
@section('page_title', 'Ringkasan Pondok (Pengasuh)')

@section('content')
<div class="lg:hidden emerald-hero islamic-pattern text-white px-5 pt-6 pb-14 rounded-b-[28px]">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-xs text-emerald-100/85">Pengasuh</p>
            <h1 class="text-xl font-extrabold mt-0.5">Ringkasan Pondok</h1>
            <p class="text-xs text-emerald-100/85 mt-0.5">Putra &amp; Putri &middot; {{ \Carbon\Carbon::parse($today)->translatedFormat('l, d F') }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-3.5 py-2 rounded-xl border border-white/30 bg-white/10 text-xs font-semibold">Keluar</button>
        </form>
    </div>
</div>

<div class="px-4 lg:px-7 -mt-9 lg:mt-6 relative z-10 max-w-4xl space-y-5" x-data="{ modalId: null, modalTitle: '', modalSub: '' }">
    <div class="soft-card-lg rounded-2xl p-5 flex items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-[#52665E]">Santri Aktif (Putra &amp; Putri)</p>
            <p class="text-3xl font-extrabold tabular-nums text-[#172621] mt-1">{{ number_format($totalSantriAktif) }}</p>
            <p class="text-xs text-[#52665E] mt-1">{{ $putraAktif }} Putra &middot; {{ $putriAktif }} Putri</p>
        </div>
        <a href="{{ route('santri.index') }}" class="px-4 py-2 rounded-xl border border-[#D6E1DC] text-xs font-semibold text-[#0F5C42] hover:bg-[#F8FAF9]">Lebih detail</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @foreach ([
            ['label' => 'Data Santri', 'route' => 'santri.index', 'icon' => 'users'],
            ['label' => 'Perizinan', 'route' => 'perizinan.index', 'icon' => 'file-check-2'],
            ['label' => 'Perpulangan', 'route' => 'perpulangan.index', 'icon' => 'log-out'],
            ['label' => 'Pelanggaran', 'route' => 'pelanggaran.index', 'icon' => 'shield-alert'],
        ] as $nav)
        <a href="{{ route($nav['route']) }}" class="emerald-hero text-white rounded-2xl p-4 flex items-center justify-center gap-2 text-xs font-bold shadow-sm hover:opacity-95">
            <i data-lucide="{{ $nav['icon'] }}" class="w-4 h-4"></i>
            <span>{{ $nav['label'] }}</span>
        </a>
        @endforeach
    </div>

    <div class="soft-card rounded-2xl p-5 space-y-3">
        <h2 class="text-sm font-bold text-[#172621]">Keterangan Hari Ini</h2>
        @foreach ([
            ['label' => 'Izin atau dispensasi', 'val' => $izinHariIni, 'route' => 'perizinan.index'],
            ['label' => 'Sakit', 'val' => $sakitHariIni, 'route' => 'absensi.index'],
            ['label' => 'Pulang', 'val' => $pulangAktif, 'route' => 'perpulangan.index'],
            ['label' => 'Alpha', 'val' => $alphaHariIni, 'route' => 'absensi.index'],
        ] as $row)
        <div class="flex items-center justify-between py-2 border-b last:border-b-0 border-[#E6ECE9]">
            <span class="text-sm text-[#172621]">{{ $row['label'] }}</span>
            <div class="flex items-center gap-3">
                <strong class="text-sm tabular-nums text-[#172621]">{{ $row['val'] }}</strong>
                <a href="{{ route($row['route']) }}" class="px-3.5 py-1.5 rounded-xl border border-[#D6E1DC] text-xs font-semibold text-[#0F5C42]">Cek</a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="soft-card rounded-2xl p-5 space-y-3">
        <h2 class="text-sm font-bold text-[#172621]">Perlu Keputusan</h2>
        @forelse ($keputusanList as $k)
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 py-2.5 border-b last:border-b-0 border-[#E6ECE9]">
            <div>
                <p class="text-sm font-semibold text-[#172621]">{{ $k->judul }}</p>
                <p class="text-xs text-[#52665E]">{{ $k->subjudul }}</p>
            </div>
            <div class="flex items-center gap-2">
                <x-badge-status :status="$k->status" />
                @if ($k->status === 'Menunggu')
                <button type="button" @click="modalId = {{ $k->id }}; modalTitle = @js($k->judul); modalSub = @js($k->subjudul)" class="px-3.5 py-1.5 rounded-xl bg-[#0F5C42] text-white text-xs font-semibold">
                    Putuskan
                </button>
                @endif
            </div>
        </div>
        @empty
        <p class="text-xs text-[#52665E]">Tidak ada eskalasi menunggu keputusan.</p>
        @endforelse
    </div>

    <div x-show="modalId !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B231B]/50 backdrop-blur-xs">
        <div @click.away="modalId = null" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E6ECE9]">
            <h3 class="text-base font-bold text-[#172621]" x-text="modalTitle"></h3>
            <p class="text-xs text-[#52665E] mt-1 mb-4" x-text="modalSub"></p>
            <form method="POST" :action="'{{ url('/keputusan') }}/' + modalId" class="space-y-3">
                @csrf @method('PATCH')
                <select name="status" class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2 text-sm">
                    <option value="Disetujui">Disetujui</option>
                    <option value="Ditolak">Ditolak</option>
                    <option value="Diputuskan">Diputuskan (Arahan Khusus)</option>
                </select>
                <textarea name="catatan_keputusan" rows="3" placeholder="Arahan atau catatan pengasuh..." class="w-full rounded-xl border border-[#D6E1DC] px-3 py-2 text-sm"></textarea>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="modalId = null" class="px-4 py-2 rounded-xl text-xs font-medium text-[#52665E]">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0F5C42] text-white text-xs font-bold">Simpan Keputusan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
