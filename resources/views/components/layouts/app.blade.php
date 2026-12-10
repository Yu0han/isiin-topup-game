@props(['title' => null])
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}isiin.gg · Top up game instan</title>
    <meta name="description" content="Top up diamond, UC, dan voucher game mobile & PC. Proses otomatis, bayar pakai QRIS, e-wallet, atau virtual account.">
    <script>
        // Terapkan tema sebelum halaman tampil supaya tidak berkedip
        const forced = new URLSearchParams(location.search).get('theme');
        if (forced === 'light' || forced === 'dark') localStorage.setItem('theme', forced);
        if (localStorage.getItem('theme') === 'light') document.documentElement.classList.remove('dark');
    </script>
    <style>[x-cloak]{display:none!important}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden">
    <header class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-4 px-6 py-6">
        <x-logo />
        <nav class="flex flex-wrap gap-7 text-[15px]" aria-label="Menu utama">
            <a href="{{ route('home') }}" @class(['transition hover:text-ink', 'text-ink' => request()->routeIs('home'), 'text-muted' => ! request()->routeIs('home')])>Beranda</a>
            <a href="{{ route('orders.lookup') }}" @class(['transition hover:text-ink', 'text-ink' => request()->routeIs('orders.*'), 'text-muted' => ! request()->routeIs('orders.*')])>Cek pesanan</a>
            <a href="{{ route('home') }}#games" class="text-muted transition hover:text-ink">Daftar game</a>
        </nav>
        <div class="flex items-center gap-3">
            <x-theme-toggle />
            <a href="{{ url('/admin') }}" class="rounded-full border border-line-strong bg-chip px-5 py-3 text-sm font-medium transition hover:-translate-y-0.5">Admin</a>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="mt-10 border-t border-line">
        <div class="mx-auto flex max-w-[1200px] flex-wrap justify-between gap-4 px-6 py-8 text-sm text-muted">
            <span>© {{ date('Y') }} isiin.gg. Proyek portofolio, bukan layanan resmi.</span>
            <span>Dibuat dengan Laravel, Tailwind CSS, dan Alpine.js</span>
        </div>
    </footer>
</body>
</html>
