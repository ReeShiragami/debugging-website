@props(['size' => 'md'])

@php
    $dimensions = match ($size) {
        'sm' => 'w-9 h-9',
        'md' => 'w-11 h-11',
        'lg' => 'w-14 h-14',
        'xl' => 'w-16 h-16',
        default => 'w-11 h-11',
    };
@endphp

<div {{ $attributes->merge(['class' => $dimensions . ' rounded-2xl bg-white p-1 shadow-sm border border-[#E6ECE9] flex items-center justify-center shrink-0 overflow-hidden']) }}>
    <img
        src="{{ asset('images/logo-pondok.png') }}"
        alt="Logo Pondok Pesantren Abu Dzarrin Al Ridlwan"
        class="w-full h-full object-contain"
        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
    />
    <span style="display:none" class="w-full h-full items-center justify-center rounded-xl bg-[#0F5C42] text-white font-bold text-xs tracking-wider">AR</span>
</div>
