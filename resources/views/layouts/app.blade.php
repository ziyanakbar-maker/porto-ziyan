<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', $pribadi->nama . ' — Portofolio & Roster #08')</title>
    <meta name="description" content="@yield('description', 'Portofolio resmi ' . $pribadi->nama . ' (NIM ' . ($pribadi->nim ?? '125103088') . ') - ' . $pribadi->tagline)" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-arena-navy text-court-slate font-sans antialiased min-h-screen relative">

    {{-- Subtle Basketball Court Geometry Background --}}
    <div class="fixed inset-0 pointer-events-none -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(249,115,22,0.12),transparent_50%),radial-gradient(ellipse_at_bottom_left,rgba(56,189,248,0.10),transparent_55%)]"></div>
        <svg class="w-full h-full opacity-[0.045]" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="xMidYMid slice">
            <rect x="60" y="40" width="1320" height="820" stroke="#F97316" stroke-width="2"/>
            <line x1="720" y1="40" x2="720" y2="860" stroke="#F97316" stroke-width="2"/>
            <circle cx="720" cy="450" r="110" stroke="#38BDF8" stroke-width="2"/>
            <circle cx="720" cy="450" r="36" stroke="#F97316" stroke-width="2"/>
            <path d="M60 190 H260 A260 260 0 0 1 260 710 H60" stroke="#F97316" stroke-width="2"/>
            <path d="M1380 190 H1180 A260 260 0 0 0 1180 710 H1380" stroke="#F97316" stroke-width="2"/>
            <rect x="60" y="340" width="210" height="220" stroke="#38BDF8" stroke-width="2"/>
            <rect x="1170" y="340" width="210" height="220" stroke="#38BDF8" stroke-width="2"/>
        </svg>
    </div>

    {{-- Top Live Arena Ticker --}}
    <div class="bg-[#070B14] border-b border-court-orange/25 text-[11px] font-mono text-court-slate">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-1.5 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-chalk-white">
                <span class="inline-block w-2 h-2 rounded-full bg-court-orange animate-pulse"></span>
                <span class="font-bold text-court-orange">SHARKS PARAMADINA</span>
                <span class="text-court-muted">|</span>
                <span>NIM {{ $pribadi->nim ?? '125103088' }}</span>
            </div>
            <div class="hidden sm:flex items-center gap-3">
                <span>DOMISILI: <strong class="text-chalk-white">{{ strtoupper($pribadi->domisili) }}</strong></span>
                <span class="text-court-muted">&bull;</span>
                <span>JERSEY: <strong class="text-sharks-teal">#{{ $pribadi->nomor_punggung ?? '08' }}</strong></span>
            </div>
        </div>
    </div>

    {{-- Scoreboard Navigation Header --}}
    <header class="sticky top-0 z-50 bg-arena-navy/90 backdrop-blur-xl border-b border-white/10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}#beranda" class="flex items-center gap-3 group">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-court-orange text-arena-navy font-display font-extrabold text-xl tracking-wider shadow-orange-glow group-hover:scale-105 transition-transform">
                    #{{ $pribadi->nomor_punggung ?? '08' }}
                </span>
                <div>
                    <span class="font-display font-bold text-lg sm:text-xl tracking-wide text-chalk-white uppercase block leading-none">
                        {{ $pribadi->nama }}
                    </span>
                    <span class="text-[10px] font-mono text-sharks-teal tracking-widest uppercase">
                        {{ $pribadi->posisi_basket ?? 'Guard • SHARKS Paramadina' }}
                    </span>
                </div>
            </a>

            <nav class="flex items-center gap-1 sm:gap-2 text-xs sm:text-sm font-medium">
                <a href="{{ route('home') }}#beranda"
                   class="px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('home') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:text-chalk-white hover:bg-white/5' }}">
                    Beranda
                </a>
                <a href="{{ route('home') }}#tentang"
                   class="px-3 py-1.5 rounded-lg text-court-slate hover:text-chalk-white hover:bg-white/5 transition-colors hidden md:inline-block">
                    Profil &amp; Atlet
                </a>
                <a href="{{ route('projects.index') }}"
                   class="px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('projects.*') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:text-chalk-white hover:bg-white/5' }}">
                    Proyek
                </a>
                <a href="{{ route('pesan.create') }}"
                   class="px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('pesan.*') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:text-chalk-white hover:bg-white/5' }}">
                    Pesan
                </a>
                <a href="{{ route('contact.create') }}"
                   class="px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('contact.*') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:text-chalk-white hover:bg-white/5' }}">
                    Kontak
                </a>
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-20 sm:space-y-24">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-white/10 mt-20 py-8 bg-[#070B14]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-court-slate">
            <div class="text-center sm:text-left">
                &copy; {{ date('Y') }} <strong class="text-chalk-white">{{ $pribadi->nama }}</strong> (NIM {{ $pribadi->nim ?? '125103088' }}). All rights reserved.
            </div>
            <div class="text-center sm:text-right font-mono text-[11px] text-court-muted flex items-center gap-3">
                <span>SHARKS Paramadina &bull; <span class="text-court-orange">Court Vision Theme</span> &bull; Laravel {{ app()->version() }}</span>
                <a href="{{ route('admin.dashboard') }}" class="text-sharks-teal hover:text-chalk-white underline">Control Panel</a>
            </div>
        </div>
    </footer>

</body>
</html>
