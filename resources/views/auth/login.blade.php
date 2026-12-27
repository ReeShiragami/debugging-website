@extends('layouts.guest')

@section('title', 'Masuk — SIPAR Pondok Pesantren Abu Dzarrin Al Ridlwan')

@section('content')
@php
    $demoRoles = [
        ['username' => 'putra1', 'label' => 'Putra 1', 'sub' => 'Akses Kalender', 'icon' => 'shield-check'],
        ['username' => 'putri1', 'label' => 'Putri 1', 'sub' => 'Asrama Putri', 'icon' => 'users'],
        ['username' => 'pengasuh', 'label' => 'Pengasuh', 'sub' => 'Keputusan', 'icon' => 'crown'],
        ['username' => 'wali.siti', 'label' => 'Walisantri', 'sub' => 'Pantau Anak', 'icon' => 'heart-handshake'],
    ];
@endphp

{{-- Tampilan Mobile: Satu Layar Penuh Tanpa Scroll --}}
<div class="lg:hidden h-[100dvh] overflow-hidden flex flex-col bg-[#F4F7F6]">
    <div class="emerald-hero islamic-pattern text-white px-5 pt-6 pb-11 rounded-b-[28px] text-center shrink-0">
        <div class="flex justify-center mb-2.5">
            <x-brand-mark size="xl" />
        </div>
        <h1 class="text-lg font-extrabold tracking-tight leading-tight">SIPAR Abu Dzarrin</h1>
        <p class="text-[11px] text-emerald-100/90 mt-0.5">Al Ridlwan · Kendal, Dander, Bojonegoro</p>
    </div>

    <div class="relative z-10 -mt-7 px-4 flex-1 flex flex-col justify-between pb-3 min-h-0">
        <div class="soft-card-lg rounded-2xl p-4 space-y-3">
            <div>
                <h2 class="text-sm font-bold text-[#172621]">Masuk ke Akun Anda</h2>
                <p class="text-[11px] text-[#52665E]">Absensi Barcode/QR &amp; Administrasi Pondok</p>
            </div>

            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-3 py-2 text-[11px] font-medium text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-2.5">
                @csrf
                <div>
                    <label class="block text-[11px] font-semibold text-[#52665E] mb-1">Nama Pengguna</label>
                    <input
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="mis. putra1"
                        required
                        class="w-full rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-3 py-2 text-sm text-[#172621] focus:border-[#0F5C42] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F5C42]/15"
                    />
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#52665E] mb-1">Kata Sandi</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        required
                        class="w-full rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-3 py-2 text-sm text-[#172621] focus:border-[#0F5C42] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F5C42]/15"
                    />
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0F5C42] hover:bg-[#0D543C] active:scale-[0.99] text-white text-sm font-bold shadow-sm transition">
                    Masuk
                </button>
            </form>

            @if (app()->environment('local'))
            <div class="pt-2 border-t border-[#E6ECE9]">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-[#52665E] text-center mb-2">Akses Cepat Demo (Lokal)</p>
                <div class="grid grid-cols-2 gap-1.5">
                    @foreach ($demoRoles as $role)
                    <form method="POST" action="{{ route('login.demo', $role['username']) }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] hover:bg-[#EAF3EF] text-xs font-semibold text-[#0F5C42] transition">
                            <i data-lucide="{{ $role['icon'] }}" class="w-3.5 h-3.5"></i>
                            <span>{{ $role['label'] }}</span>
                        </button>
                    </form>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <p class="text-center text-[10px] text-[#52665E] pt-2">
            &copy; {{ date('Y') }} Pondok Pesantren Abu Dzarrin Al Ridlwan
        </p>
    </div>
</div>

{{-- Tampilan Desktop: Split Emerald + Form --}}
<div class="hidden lg:grid lg:grid-cols-12 min-h-screen">
    <div class="lg:col-span-6 xl:col-span-7 emerald-hero islamic-pattern text-white p-12 flex flex-col justify-between relative overflow-hidden">
        <div class="flex items-center gap-3.5">
            <x-brand-mark size="lg" />
            <div>
                <p class="font-extrabold text-lg leading-tight tracking-tight">SIPAR</p>
                <p class="text-xs text-emerald-100/90">Sistem Informasi Pondok Pesantren</p>
            </div>
        </div>

        <div class="max-w-xl my-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[#FCF6E8] text-xs font-semibold border border-white/20 mb-5">
                <i data-lucide="scan-line" class="w-3.5 h-3.5"></i>
                Absensi Barcode &amp; QR Code Terpadu
            </span>
            <h1 class="text-4xl font-extrabold leading-tight tracking-tight">
                Pondok Pesantren Abu Dzarrin Al Ridlwan
            </h1>
            <p class="text-emerald-100/90 mt-4 text-base leading-relaxed">
                Platform layanan digital pesantren untuk pengelolaan Absensi cepat, Data Santri, Perizinan, Perpulangan, Pelanggaran, Tabungan, Laporan Bulanan, dan Kalender Kegiatan dengan isolasi data Asrama Putra &amp; Putri.
            </p>
            <div class="grid grid-cols-3 gap-4 mt-8">
                <div class="rounded-2xl bg-white/10 border border-white/15 p-4">
                    <p class="text-2xl font-extrabold tabular-nums">9</p>
                    <p class="text-xs text-emerald-100/80 mt-0.5">Kegiatan Harian</p>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/15 p-4">
                    <p class="text-2xl font-extrabold tabular-nums">QR</p>
                    <p class="text-xs text-emerald-100/80 mt-0.5">Kartu CR80 Santri</p>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/15 p-4">
                    <p class="text-2xl font-extrabold tabular-nums">5</p>
                    <p class="text-xs text-emerald-100/80 mt-0.5">Peran Terpisah</p>
                </div>
            </div>
        </div>

        <p class="text-xs text-emerald-100/75">
            Kendal, Dander, Bojonegoro &middot; Dibangun dengan Laravel 11, Blade &amp; MySQL
        </p>
    </div>

    <div class="lg:col-span-6 xl:col-span-5 flex items-center justify-center p-10 bg-[#F4F7F6] islamic-pattern-subtle">
        <div class="w-full max-w-md soft-card-lg rounded-3xl p-8 space-y-6">
            <div>
                <h2 class="text-2xl font-extrabold text-[#172621]">Selamat Datang</h2>
                <p class="text-sm text-[#52665E] mt-1">Silakan masuk menggunakan akun pengurus, pengasuh, atau walisantri.</p>
            </div>

            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-medium text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1.5">Nama Pengguna</label>
                    <input
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan nama pengguna"
                        required
                        class="w-full rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-4 py-2.5 text-sm focus:border-[#0F5C42] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F5C42]/15"
                    />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52665E] mb-1.5">Kata Sandi</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        required
                        class="w-full rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] px-4 py-2.5 text-sm focus:border-[#0F5C42] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F5C42]/15"
                    />
                </div>
                <label class="flex items-center gap-2 text-xs text-[#52665E]">
                    <input type="checkbox" name="remember" class="rounded border-[#D6E1DC] text-[#0F5C42] focus:ring-[#0F5C42]">
                    Ingat sesi masuk saya
                </label>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#0F5C42] hover:bg-[#0D543C] text-white text-sm font-bold shadow-sm transition">
                    Masuk ke SIPAR
                </button>
            </form>

            @if (app()->environment('local'))
            <div class="pt-5 border-t border-[#E6ECE9]">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#52665E] mb-3">Akses Cepat Demo (Mode Lokal)</p>
                <div class="grid grid-cols-2 gap-2.5">
                    @foreach ($demoRoles as $role)
                    <form method="POST" action="{{ route('login.demo', $role['username']) }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 p-3 rounded-xl border border-[#D6E1DC] bg-[#F8FAF9] hover:bg-[#EAF3EF] hover:border-[#0F5C42]/40 text-left transition">
                            <span class="w-8 h-8 rounded-lg bg-[#0F5C42]/10 text-[#0F5C42] flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $role['icon'] }}" class="w-4 h-4"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-[#172621] truncate">{{ $role['label'] }}</p>
                                <p class="text-[10px] text-[#52665E] truncate">{{ $role['sub'] }}</p>
                            </div>
                        </button>
                    </form>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
