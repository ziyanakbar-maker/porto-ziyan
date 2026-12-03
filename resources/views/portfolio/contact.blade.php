@extends('layouts.app')

@section('title', $pribadi->nama . ' — Kontak & Formulir')

@section('content')
    <section class="pt-4 sm:pt-8 space-y-4">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold text-court-orange bg-court-orange/10 border border-court-orange/30">
            // direct pass
        </div>
        <h1 class="text-3xl sm:text-5xl font-display font-extrabold tracking-tight text-chalk-white uppercase">
            Hubungi Saya
        </h1>
        <p class="text-sm sm:text-base text-court-slate max-w-3xl leading-relaxed">
            Punya ide proyek web, tawaran magang, atau ingin mengajak sparing basket bersama SHARKS Paramadina? Lengkapi formulir di bawah ini.
        </p>
    </section>

    @if (session('contact_success'))
        <div class="p-4 rounded-xl border bg-emerald-950/50 border-emerald-500/40 text-emerald-200 flex items-center gap-3">
            <span class="text-lg font-bold">✓</span>
            <p class="text-sm font-medium">{{ session('contact_success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl border bg-rose-950/50 border-rose-500/40 text-rose-200 space-y-1">
            <div class="font-semibold text-sm">Mohon periksa kembali isian formulir:</div>
            <ul class="list-disc list-inside text-xs space-y-0.5 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <aside class="lg:col-span-5 court-card court-card-accent rounded-2xl p-6 sm:p-8 space-y-6">
            <div>
                <div class="text-xs font-mono text-court-orange uppercase tracking-wider mb-1">// saluran resmi</div>
                <h2 class="text-xl font-bold text-chalk-white">Informasi Kontak</h2>
            </div>

            <div class="flex items-center gap-4 p-4 bg-arena-navy/70 rounded-xl border border-white/10">
                <img
                    src="{{ asset($pribadi->avatar ?: 'avatar-ziyan.svg') }}"
                    alt="Avatar {{ $pribadi->nama }}"
                    width="60"
                    height="60"
                    class="w-14 h-14 rounded-xl border-2 border-court-orange/50 object-cover"
                />
                <div>
                    <strong class="text-chalk-white text-sm block">{{ $pribadi->nama }}</strong>
                    <span class="text-sharks-teal text-xs font-mono block">NIM {{ $pribadi->nim ?? '125103088' }}</span>
                    <span class="text-court-slate text-xs">{{ $pribadi->domisili }}</span>
                </div>
            </div>

            <ul class="space-y-3 text-xs sm:text-sm">
                <li class="flex gap-3">
                    <span class="text-court-muted w-24 shrink-0 font-mono">Email:</span>
                    <a href="mailto:{{ $pribadi->email }}" class="text-chalk-white underline break-all hover:text-court-orange">
                        {{ $pribadi->email }}
                    </a>
                </li>
                @if ($pribadi->github_url)
                    <li class="flex gap-3">
                        <span class="text-court-muted w-24 shrink-0 font-mono">GitHub:</span>
                        <a href="{{ $pribadi->github_url }}" target="_blank" rel="noopener noreferrer" class="text-chalk-white underline hover:text-court-orange">
                            {{ str_replace('https://', '', $pribadi->github_url) }}
                        </a>
                    </li>
                @endif
                @if ($pribadi->instagram_url)
                    <li class="flex gap-3">
                        <span class="text-court-muted w-24 shrink-0 font-mono">Instagram:</span>
                        <a href="{{ $pribadi->instagram_url }}" target="_blank" rel="noopener noreferrer" class="text-chalk-white underline hover:text-court-orange">
                            {{ str_replace('https://', '', $pribadi->instagram_url) }}
                        </a>
                    </li>
                @endif
            </ul>

            <div class="p-4 bg-court-orange/10 border border-court-orange/30 rounded-xl">
                <span class="text-court-orange text-xs font-semibold block mb-1">● Status Aktif:</span>
                <p class="text-chalk-white text-xs">{{ $pribadi->status_kerja }}</p>
            </div>
        </aside>

        <article class="lg:col-span-7 court-card rounded-2xl p-6 sm:p-8">
            <div class="text-xs font-mono text-sharks-teal uppercase tracking-wider mb-1">// kirim pesan langsung</div>
            <h2 class="text-xl font-bold text-chalk-white mb-6">Formulir Pesan</h2>

            <form id="contact-form" method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="source" value="contact" />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama" class="block text-xs font-medium text-chalk-white mb-1.5">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Andi Wijaya" required
                            class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-medium text-chalk-white mb-1.5">Alamat Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@domain.com" required
                            class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                    </div>
                </div>

                <div>
                    <label for="telepon" class="block text-xs font-medium text-chalk-white mb-1.5">Nomor WhatsApp / Telepon (Opsional)</label>
                    <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}" placeholder="+62 812-xxxx-xxxx"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <span class="block text-xs font-medium text-chalk-white mb-2">Kategori Keperluan *</span>
                        <div class="space-y-1.5 text-xs text-court-slate">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="kategori" value="proyek" @checked(old('kategori', 'proyek') === 'proyek') class="accent-orange-500" />
                                <span>Kolaborasi Proyek Web</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="kategori" value="sparing" @checked(old('kategori') === 'sparing') class="accent-orange-500" />
                                <span>Undangan Sparing / Turnamen Basket</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="kategori" value="karir" @checked(old('kategori') === 'karir') class="accent-orange-500" />
                                <span>Tawaran Magang / Karir</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="kategori" value="diskusi" @checked(old('kategori') === 'diskusi') class="accent-orange-500" />
                                <span>Diskusi Umum</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="layanan" class="block text-xs font-medium text-chalk-white mb-1.5">Bidang Terkait</label>
                        <select id="layanan" name="layanan" class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange">
                            <option value="web" @selected(old('layanan', 'web') === 'web')>Web Development (Laravel / Tailwind)</option>
                            <option value="uiux" @selected(old('layanan') === 'uiux')>UI/UX &amp; Frontend Design</option>
                            <option value="basket" @selected(old('layanan') === 'basket')>Basket / SHARKS Paramadina</option>
                            <option value="organisasi" @selected(old('layanan') === 'organisasi')>Kegiatan Kampus &amp; Organisasi</option>
                            <option value="lainnya" @selected(old('layanan') === 'lainnya')>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="pesan" class="block text-xs font-medium text-chalk-white mb-1.5">Isi Pesan *</label>
                    <textarea id="pesan" name="pesan" rows="5" placeholder="Tuliskan gambaran proyek, jadwal sparing, atau pertanyaan Anda di sini..." required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange">{{ old('pesan') }}</textarea>
                </div>

                <label class="flex items-start gap-2.5 cursor-pointer text-xs text-court-slate">
                    <input type="checkbox" name="persetujuan" value="1" required checked class="accent-orange-500 mt-0.5" />
                    <span>Saya menyetujui data formulir ini digunakan untuk keperluan komunikasi balasan.</span>
                </label>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit" class="flex-1 py-3 px-6 rounded-lg font-bold text-sm text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow cursor-pointer">
                        Kirim Pesan Sekarang &rarr;
                    </button>
                    <button type="reset" class="py-3 px-6 rounded-lg font-semibold text-sm text-chalk-white bg-arena-navy border border-white/15 hover:border-white/30 transition-all cursor-pointer">
                        Reset Isian
                    </button>
                </div>
            </form>
        </article>
    </section>
@endsection
