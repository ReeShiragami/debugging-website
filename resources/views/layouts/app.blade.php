<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPAR — Pondok Pesantren Abu Dzarrin Al Ridlwan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
</head>
<body class="bg-[#F4F7F6] text-[#172621] antialiased min-h-screen" x-data="{ confirmOpen: false, confirmTitle: '', confirmDesc: '', confirmAction: null, confirmMethod: 'DELETE' }"
    @sipar:confirm.window="confirmTitle = $event.detail.title; confirmDesc = $event.detail.desc; confirmAction = $event.detail.action; confirmMethod = $event.detail.method || 'DELETE'; confirmOpen = true;">

@php
    $u = auth()->user();
    $isStaff = $u && ($u->isPengurus() || $u->isPengasuh());
    $navItems = [
        ['route' => 'dashboard', 'label' => 'Beranda', 'icon' => 'layout-dashboard'],
        ['route' => 'santri.index', 'label' => 'Data Santri', 'icon' => 'users'],
        ['route' => 'absensi.index', 'label' => 'Absensi', 'icon' => 'scan-line'],
        ['route' => 'perizinan.index', 'label' => 'Perizinan', 'icon' => 'file-check-2'],
        ['route' => 'perpulangan.index', 'label' => 'Perpulangan', 'icon' => 'log-out'],
        ['route' => 'pelanggaran.index', 'label' => 'Pelanggaran', 'icon' => 'shield-alert'],
        ['route' => 'tabungan.index', 'label' => 'Tabungan', 'icon' => 'wallet'],
        ['route' => 'laporan.index', 'label' => 'Laporan', 'icon' => 'bar-chart-3'],
        ['route' => 'kalender.index', 'label' => 'Kalender', 'icon' => 'calendar-days'],
    ];
@endphp

<div class="min-h-screen flex">
    {{-- Sidebar Desktop (Khusus Pengurus & Pengasuh) --}}
    @if ($isStaff)
    <aside class="no-print hidden lg:flex lg:flex-col w-64 shrink-0 emerald-sidebar islamic-pattern text-white sticky top-0 h-screen border-r border-white/10">
        <div class="px-5 py-5 flex items-center gap-3 border-b border-white/10">
            <x-brand-mark size="md" />
            <div class="min-w-0">
                <p class="font-bold text-sm leading-tight truncate">SIPAR</p>
                <p class="text-[11px] text-emerald-100/80 truncate">Abu Dzarrin Al Ridlwan</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['route']) || ($item['route'] === 'absensi.index' && request()->routeIs('absensi.*')); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ $active ? 'bg-white text-[#0B4330] font-semibold shadow-sm' : 'text-emerald-50/85 hover:bg-white/10 hover:text-white' }}"
                >
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 {{ $active ? 'text-[#0F5C42]' : 'text-emerald-200' }}"></i>
                    <span>{{ $item['label'] }}</span>
                    @if ($item['route'] === 'kalender.index' && $u->can_edit_calendar)
                        <span class="ml-auto text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#FCF6E8] text-[#9A6E1B]">EDIT</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-white/10 space-y-3">
            <div class="flex items-center gap-3 bg-white/10 rounded-xl p-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#C6922D] text-white font-bold text-xs flex items-center justify-center shrink-0">
                    {{ strtoupper(substr($u->name, 0, 2)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold truncate">{{ $u->name }}</p>
                    <p class="text-[11px] text-emerald-100/80 truncate">{{ $u->scopeLabel() }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-emerald-50 border border-white/20 hover:bg-white/10 transition">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>
    @endif

    {{-- Konten Utama --}}
    <div class="flex-1 min-w-0 flex flex-col">
        {{-- Topbar Desktop --}}
        @if ($isStaff)
        <header class="no-print hidden lg:flex items-center justify-between px-7 py-3.5 bg-white border-b border-[#E6ECE9] sticky top-0 z-20">
            <div>
                <h1 class="text-lg font-bold text-[#172621] leading-tight">@yield('page_title', 'Beranda')</h1>
                <p class="text-xs text-[#52665E]">Pondok Pesantren Abu Dzarrin Al Ridlwan · {{ \Carbon\Carbon::today()->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1.5 rounded-xl bg-[#FCF6E8] border border-[#EED9A4] text-[#8F6516] text-xs font-semibold">
                    {{ $u->scopeLabel() }}
                </span>
                @if ($u->isPengurus())
                <a href="{{ route('absensi.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0F5C42] hover:bg-[#0D543C] text-white text-xs font-semibold transition shadow-sm">
                    <i data-lucide="scan-line" class="w-4 h-4"></i>
                    <span>Scan QR/Barcode</span>
                </a>
                @endif
            </div>
        </header>
        @endif

        <main class="flex-1 {{ $isStaff ? 'pb-24 lg:pb-8' : 'pb-10' }}">
            @yield('content')
        </main>
    </div>
</div>

{{-- Bottom Navigation Mobile (Khusus Pengurus) --}}
@if ($u && $u->isPengurus())
<nav class="no-print lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur border-t border-[#E6ECE9] px-2 pt-1.5 pb-[max(0.5rem,env(safe-area-inset-bottom))]">
    <div class="grid grid-cols-5 items-end max-w-md mx-auto">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 py-1 text-[11px] font-medium {{ request()->routeIs('dashboard') ? 'text-[#0F5C42] font-semibold' : 'text-[#52665E]' }}">
            <i data-lucide="home" class="w-5 h-5"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('santri.index') }}" class="flex flex-col items-center gap-1 py-1 text-[11px] font-medium {{ request()->routeIs('santri.*') ? 'text-[#0F5C42] font-semibold' : 'text-[#52665E]' }}">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span>Santri</span>
        </a>
        <a href="{{ route('absensi.index') }}" class="flex flex-col items-center -mt-6">
            <span class="w-14 h-14 rounded-2xl emerald-hero text-white shadow-lg border-4 border-white flex items-center justify-center">
                <i data-lucide="scan-line" class="w-6 h-6"></i>
            </span>
            <span class="text-[11px] font-semibold text-[#0F5C42] mt-1">Scan</span>
        </a>
        <a href="{{ route('perizinan.index') }}" class="flex flex-col items-center gap-1 py-1 text-[11px] font-medium {{ request()->routeIs('perizinan.*') ? 'text-[#0F5C42] font-semibold' : 'text-[#52665E]' }}">
            <i data-lucide="file-check-2" class="w-5 h-5"></i>
            <span>Izin</span>
        </a>
        <a href="{{ route('laporan.index') }}" class="flex flex-col items-center gap-1 py-1 text-[11px] font-medium {{ request()->routeIs('laporan.*') ? 'text-[#0F5C42] font-semibold' : 'text-[#52665E]' }}">
            <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
            <span>Laporan</span>
        </a>
    </div>
</nav>
@endif

{{-- Modal Konfirmasi Kustom (Pengganti confirm() bawaan browser) --}}
<div x-show="confirmOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B231B]/50 backdrop-blur-xs">
    <div @click.away="confirmOpen = false" class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl border border-[#E6ECE9]">
        <div class="w-11 h-11 rounded-2xl bg-rose-50 text-[#B9382C] flex items-center justify-center mb-4">
            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
        </div>
        <h3 class="text-base font-bold text-[#172621]" x-text="confirmTitle"></h3>
        <p class="text-sm text-[#52665E] mt-1.5" x-text="confirmDesc"></p>
        <div class="mt-5 flex items-center justify-end gap-2.5">
            <button type="button" @click="confirmOpen = false" class="px-4 py-2 rounded-xl text-sm font-medium text-[#52665E] hover:bg-slate-100 transition">Batal</button>
            <form method="POST" :action="confirmAction">
                @csrf
                <input type="hidden" name="_method" :value="confirmMethod">
                <button type="submit" class="px-4 py-2 rounded-xl text-sm font-semibold bg-[#B9382C] hover:bg-[#9E2E24] text-white transition">Ya, Lanjutkan</button>
            </form>
        </div>
    </div>
</div>

{{-- Toast Notifikasi --}}
@if (session('toast'))
<div
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 4200)"
    x-show="show"
    x-transition
    class="no-print fixed top-4 right-4 z-50 max-w-sm rounded-2xl px-4 py-3 text-sm font-medium shadow-lg border bg-white border-[#E6ECE9] text-[#172621] flex items-start gap-2.5"
>
    <span class="mt-1.5 w-2.5 h-2.5 rounded-full shrink-0 {{ session('toast.type') === 'error' ? 'bg-rose-600' : (session('toast.type') === 'warning' ? 'bg-amber-500' : 'bg-[#0F5C42]') }}"></span>
    <span class="flex-1">{{ session('toast.message') }}</span>
    <button type="button" @click="show = false" class="text-[#52665E] hover:text-[#172621] ml-1">&times;</button>
</div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
    });
</script>
@stack('scripts')
</body>
</html>
