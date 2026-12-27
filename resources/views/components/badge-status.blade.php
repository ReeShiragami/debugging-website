@props(['status' => ''])

@php
    $palette = match ($status) {
        'Hadir', 'Sudah kembali', 'Ringan', 'Setor', 'Biasa', 'Aktif', 'Disetujui'
            => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'Sakit', 'Sedang', 'Tarik', 'Ujian', 'Menunggu'
            => 'bg-amber-50 text-amber-800 border-amber-200',
        'Izin', 'Sedang pulang'
            => 'bg-sky-50 text-sky-800 border-sky-200',
        'Dispensasi'
            => 'bg-teal-50 text-teal-800 border-teal-200',
        'Pulang', 'Alumni'
            => 'bg-indigo-50 text-indigo-800 border-indigo-200',
        'Kembali terlambat'
            => 'bg-orange-50 text-orange-800 border-orange-200',
        'Alpha', 'Terlambat', 'Berat', 'Libur', 'Ditolak'
            => 'bg-rose-50 text-rose-800 border-rose-200',
        default
            => 'bg-slate-50 text-slate-700 border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap ' . $palette]) }}>
    {{ $status }}
</span>
