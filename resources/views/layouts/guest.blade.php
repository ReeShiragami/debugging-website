<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk — SIPAR Abu Dzarrin Al Ridlwan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
</head>
<body class="bg-[#F4F7F6] text-[#172621] antialiased">
    @yield('content')

    @if (session('toast'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 3800)"
            x-show="show"
            x-transition
            class="fixed top-4 right-4 z-50 max-w-sm rounded-2xl px-4 py-3 text-sm font-medium shadow-lg border bg-white border-[#E6ECE9] text-[#172621] flex items-center gap-2.5"
        >
            <span class="w-2.5 h-2.5 rounded-full {{ session('toast.type') === 'error' ? 'bg-rose-600' : (session('toast.type') === 'warning' ? 'bg-amber-500' : 'bg-[#0F5C42]') }}"></span>
            <span>{{ session('toast.message') }}</span>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) window.lucide.createIcons();
        });
    </script>
</body>
</html>
