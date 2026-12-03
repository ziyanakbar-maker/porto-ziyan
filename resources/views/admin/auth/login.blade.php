<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Control Panel — Ziyan Akbar Ramadhan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-arena-navy text-court-slate font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md space-y-6">
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-court-orange text-arena-navy font-display font-extrabold text-3xl shadow-orange-glow">
                #08
            </div>
            <h1 class="text-3xl font-display font-extrabold text-chalk-white uppercase tracking-wide">
                Arena Control Panel
            </h1>
            <p class="text-xs font-mono text-sharks-teal uppercase tracking-widest">
                Ziyan Akbar Ramadhan &bull; NIM 125103088
            </p>
        </div>

        <div class="court-card court-card-accent rounded-2xl p-6 sm:p-8 space-y-5">
            @if (session('success'))
                <div class="p-3 rounded-lg bg-emerald-950/50 border border-emerald-500/40 text-emerald-200 text-xs">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3 rounded-lg bg-rose-950/50 border border-rose-500/40 text-rose-200 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-medium text-chalk-white mb-1.5">Email Admin</label>
                    <input type="email" id="email" name="email" value="{{ old('email', app()->isLocal() ? 'admin@ziyanakbar.my.id' : '') }}" required autofocus
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-chalk-white mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>

                <label class="flex items-center gap-2 text-xs text-court-slate cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="accent-orange-500" />
                    <span>Ingat sesi login saya</span>
                </label>

                <button type="submit" class="w-full py-3 px-6 rounded-lg font-bold text-sm text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow cursor-pointer">
                    Masuk ke Control Panel &rarr;
                </button>
            </form>

            @if (app()->isLocal())
                <div class="p-3 rounded-lg bg-arena-navy/80 border border-white/10 text-[11px] font-mono text-court-slate space-y-1">
                    <div class="text-court-orange font-bold">Default Local Credentials:</div>
                    <div>Email: <span class="text-chalk-white">admin@ziyanakbar.my.id</span></div>
                    <div>Password: <span class="text-chalk-white">password123</span></div>
                </div>
            @endif
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs font-mono text-sharks-teal hover:underline">&larr; Kembali ke Portofolio Publik</a>
        </div>
    </div>

</body>
</html>
