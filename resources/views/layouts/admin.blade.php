<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Control Panel — Ziyan Akbar Ramadhan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-arena-navy text-court-slate font-sans antialiased min-h-screen flex flex-col md:flex-row">
    @php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->unread()->count();
    @endphp

    {{-- Sidebar --}}
    <aside class="w-full md:w-64 bg-[#070B14] border-b md:border-b-0 md:border-r border-white/10 shrink-0 flex flex-col">
        <div class="p-5 border-b border-white/10 flex items-center justify-between md:justify-start gap-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-court-orange text-arena-navy font-display font-extrabold text-xl shadow-orange-glow">
                    #08
                </span>
                <div>
                    <div class="font-display font-bold text-lg text-chalk-white uppercase leading-none">Control Panel</div>
                    <div class="text-[10px] font-mono text-sharks-teal uppercase tracking-wider">Coach's Room</div>
                </div>
            </a>
        </div>

        <nav class="p-4 flex-1 space-y-1.5 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:bg-white/5 hover:text-chalk-white' }}">
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.profile.edit') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.profile.*') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:bg-white/5 hover:text-chalk-white' }}">
                <span>Profil &amp; Atlet</span>
            </a>
            <a href="{{ route('admin.projects.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.projects.*') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:bg-white/5 hover:text-chalk-white' }}">
                <span>Proyek Portofolio</span>
            </a>
            <a href="{{ route('admin.skills.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.skills.*') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:bg-white/5 hover:text-chalk-white' }}">
                <span>Skill &amp; Game Plan</span>
            </a>
            <a href="{{ route('admin.educations.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.educations.*') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:bg-white/5 hover:text-chalk-white' }}">
                <span>Pendidikan</span>
            </a>
            <a href="{{ route('admin.experiences.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.experiences.*') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:bg-white/5 hover:text-chalk-white' }}">
                <span>Pengalaman</span>
            </a>
            <a href="{{ route('admin.messages.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.messages.*') ? 'bg-court-orange text-arena-navy font-bold' : 'text-court-slate hover:bg-white/5 hover:text-chalk-white' }}">
                <span>Pesan Masuk</span>
                @if ($unreadMessagesCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold {{ request()->routeIs('admin.messages.*') ? 'bg-arena-navy text-court-orange' : 'bg-court-orange text-arena-navy' }}">
                        {{ $unreadMessagesCount }}
                    </span>
                @endif
            </a>
        </nav>

        <div class="p-4 border-t border-white/10 space-y-2">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
               class="block w-full text-center px-3 py-2 rounded-lg text-xs font-mono text-sharks-teal bg-sharks-teal/10 border border-sharks-teal/30 hover:bg-sharks-teal/20 transition-colors">
                Lihat Website Publik &nearr;
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full px-3 py-2 rounded-lg text-xs font-semibold text-rose-300 bg-rose-950/40 border border-rose-500/30 hover:bg-rose-950/70 transition-colors cursor-pointer">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-arena-court/80 border-b border-white/10 px-6 flex items-center justify-between">
            <h1 class="font-display font-bold text-xl sm:text-2xl text-chalk-white uppercase tracking-wide">
                @yield('header', 'Dashboard')
            </h1>
            <div class="text-xs font-mono text-court-slate">
                Admin: <strong class="text-chalk-white">{{ auth()->user()->name ?? 'Ziyan' }}</strong>
            </div>
        </header>

        <main class="p-6 sm:p-8 space-y-6 flex-1">
            @if (session('success'))
                <div class="p-4 rounded-xl border bg-emerald-950/50 border-emerald-500/40 text-emerald-200 text-sm font-medium flex items-center gap-2">
                    <span>✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl border bg-rose-950/50 border-rose-500/40 text-rose-200 space-y-1">
                    <div class="font-semibold text-sm">Terdapat kesalahan input:</div>
                    <ul class="list-disc list-inside text-xs space-y-0.5 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
