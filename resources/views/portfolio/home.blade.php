@extends('layouts.app')

@section('title', $pribadi->nama . ' — Portofolio & Roster #08')

@section('content')
    {{-- Banner Cuaca Open-Meteo (Unit 1 Langkah 1.4) --}}
    @if ($suhu !== null)
        <div class="p-3.5 rounded-xl bg-sharks-teal/10 border border-sharks-teal/35 text-chalk-white flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm font-mono">
            <div class="flex items-center gap-2.5">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-sharks-teal animate-pulse"></span>
                <span>Cuaca Jakarta saat ini: <strong class="text-sharks-teal">{{ $suhu }} &deg;C</strong></span>
                @if ($kecepatanAngin !== null)
                    <span class="text-court-muted">&bull;</span>
                    <span class="text-court-slate">Angin {{ $kecepatanAngin }} km/j</span>
                @endif
            </div>
            <span class="text-[11px] text-court-muted">Open-Meteo API</span>
        </div>
    @else
        <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-court-slate flex items-center justify-between gap-2 text-xs font-mono">
            <span>Info Cuaca Jakarta: Data cuaca sementara tidak tersedia (mode fallback).</span>
            <span class="text-[11px] text-court-muted">Open-Meteo API</span>
        </div>
    @endif

    {{-- 1. HERO: PLAYER SCOUTING & INTRO --}}
    <section id="beranda" class="pt-4 sm:pt-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            {{-- Left Column: Identity & CTA --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold text-court-orange bg-court-orange/10 border border-court-orange/30">
                    <span>NIM {{ $pribadi->nim ?? '125103088' }}</span>
                    <span class="text-court-muted">&bull;</span>
                    <span class="text-chalk-white">{{ $pribadi->domisili }}</span>
                </div>

                <h1 class="text-4xl sm:text-6xl font-display font-extrabold tracking-tight text-chalk-white uppercase leading-[0.95]">
                    {{ $pribadi->nama }}
                </h1>

                <p class="text-base sm:text-xl font-semibold text-sharks-teal font-mono">
                    {{ $pribadi->tagline }}
                </p>

                <p class="text-sm sm:text-base text-court-slate leading-relaxed max-w-2xl">
                    {{ $pribadi->bio_ringkas }}
                </p>

                <div class="flex flex-wrap gap-2">
                    @foreach ($pribadi->badges ?? [] as $idx => $badge)
                        <span class="px-3 py-1 rounded-md text-xs font-mono {{ $idx === 0 ? 'bg-court-orange/15 text-court-orange border border-court-orange/35' : 'bg-white/5 text-court-slate border border-white/10' }}">
                            {{ $badge }}
                        </span>
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg font-bold text-sm text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow">
                        <span>Lihat Proyek &amp; Box Score</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ route('contact.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg font-semibold text-sm text-chalk-white bg-arena-surface border border-white/15 hover:border-sharks-teal/50 hover:text-sharks-teal transition-all">
                        <span>Ajak Kolaborasi / Sparing</span>
                    </a>
                </div>
            </div>

            {{-- Right Column: SHARKS Player Scouting Card --}}
            <div class="lg:col-span-5">
                <div class="court-card court-card-accent rounded-2xl p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <span class="text-xs font-mono uppercase tracking-widest text-court-orange font-bold">Player Scouting Card</span>
                        <span class="px-2.5 py-0.5 rounded bg-sharks-teal/15 text-sharks-teal border border-sharks-teal/30 text-[11px] font-mono font-bold">
                            ACTIVE ROSTER
                        </span>
                    </div>

                    <div class="flex items-center gap-4">
                        <img
                            src="{{ asset($pribadi->avatar ?: 'avatar-ziyan.svg') }}"
                            alt="Avatar {{ $pribadi->nama }}"
                            class="w-24 h-24 rounded-xl object-cover border-2 border-court-orange/50 shadow-lg shrink-0"
                            width="96"
                            height="96"
                        />
                        <div class="space-y-1">
                            <div class="text-xs font-mono text-court-muted uppercase">SHARKS Paramadina</div>
                            <div class="text-2xl font-display font-extrabold text-chalk-white uppercase leading-none">
                                #{{ $pribadi->nomor_punggung ?? '08' }} Ziyan Akbar
                            </div>
                            <div class="text-xs font-mono text-sharks-teal">{{ $pribadi->posisi_basket ?? 'Guard • SHARKS Paramadina' }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <div class="p-3 rounded-xl bg-arena-navy/70 border border-white/10">
                            <div class="text-[10px] font-mono text-court-muted uppercase">Kampus</div>
                            <div class="text-xs font-bold text-chalk-white mt-0.5">Univ. Paramadina</div>
                        </div>
                        <div class="p-3 rounded-xl bg-arena-navy/70 border border-white/10">
                            <div class="text-[10px] font-mono text-court-muted uppercase">NIM</div>
                            <div class="text-xs font-bold text-court-orange font-mono mt-0.5">{{ $pribadi->nim ?? '125103088' }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-arena-navy/70 border border-white/10">
                            <div class="text-[10px] font-mono text-court-muted uppercase">Organisasi</div>
                            <div class="text-xs font-bold text-sharks-teal mt-0.5">SHARKS Basketball</div>
                        </div>
                        <div class="p-3 rounded-xl bg-arena-navy/70 border border-white/10">
                            <div class="text-[10px] font-mono text-court-muted uppercase">Domisili</div>
                            <div class="text-xs font-bold text-chalk-white mt-0.5">Tangerang Selatan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TENTANG SAYA & PROFIL --}}
    <section id="tentang" class="space-y-8">
        <div class="border-b border-white/10 pb-3 flex items-end justify-between">
            <div>
                <div class="text-xs font-mono text-court-orange uppercase tracking-widest">// scouting report</div>
                <h2 class="text-2xl sm:text-4xl font-display font-bold text-chalk-white uppercase">Tentang Saya</h2>
            </div>
            <span class="text-xs font-mono text-court-muted hidden sm:inline">STUDENT-ATHLETE &bull; DEVELOPER</span>
        </div>

        <article class="court-card rounded-2xl p-6 sm:p-8 space-y-4 text-sm sm:text-base text-court-slate leading-relaxed">
            <h3 class="text-lg font-bold text-chalk-white flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-court-orange"></span>
                <span>Profil Mahasiswa &amp; Pemain Basket</span>
            </h3>
            @foreach ($pribadi->bio_lengkap ?? [] as $para)
                <p>{{ $para }}</p>
            @endforeach
        </article>

        {{-- Skill Arsenal (Rating Bars) & 4-Quarter Game Plan --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="court-card rounded-2xl p-6 space-y-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-chalk-white font-display uppercase tracking-wide">Skill Arsenal (Court &amp; Code)</h3>
                    <span class="text-[11px] font-mono text-court-orange">RATING %</span>
                </div>
                <div class="space-y-4">
                    @foreach ($spesialisasi as $skill)
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs sm:text-sm">
                                <span class="font-semibold text-chalk-white">{{ $skill->judul }}</span>
                                <span class="font-mono text-court-orange font-bold">{{ $skill->level ?? 85 }}%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-arena-navy overflow-hidden border border-white/10">
                                <div class="h-full rounded-full bg-gradient-to-r from-court-orange to-sharks-teal" style="width: {{ min(100, max(10, $skill->level ?? 85)) }}%"></div>
                            </div>
                            <p class="text-xs text-court-slate">{{ $skill->detail }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="court-card rounded-2xl p-6 space-y-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-chalk-white font-display uppercase tracking-wide">4-Quarter Game Plan</h3>
                    <span class="text-[11px] font-mono text-sharks-teal">WORKFLOW</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($metodologi as $m)
                        <div class="p-4 rounded-xl bg-arena-navy/70 border border-white/10 space-y-1.5">
                            <h4 class="text-xs font-mono font-bold text-court-orange">{{ $m->judul }}</h4>
                            <p class="text-xs text-court-slate leading-relaxed">{{ $m->detail }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Pengalaman & Pendidikan --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="court-card rounded-2xl p-6 space-y-4">
                <div class="text-xs font-mono text-court-orange uppercase">// organisasi &amp; pengalaman</div>
                <h3 class="text-xl font-display font-bold text-chalk-white uppercase">Track Record</h3>
                <div class="space-y-5 border-l-2 border-court-orange/40 pl-4 ml-1">
                    @foreach ($pengalaman as $idx => $exp)
                        <div class="relative">
                            <span class="absolute -left-[21px] top-1.5 w-2.5 h-2.5 rounded-full {{ $idx === 0 ? 'bg-court-orange' : 'bg-sharks-teal' }}"></span>
                            <h4 class="font-semibold text-chalk-white text-sm sm:text-base">{{ $exp->posisi }}</h4>
                            <div class="text-xs font-mono text-sharks-teal">{{ $exp->instansi }} &bull; {{ $exp->periode }}</div>
                            <p class="text-xs sm:text-sm text-court-slate mt-1">{{ $exp->deskripsi }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="court-card rounded-2xl p-6 space-y-4">
                <div class="text-xs font-mono text-sharks-teal uppercase">// riwayat akademik</div>
                <h3 class="text-xl font-display font-bold text-chalk-white uppercase">Pendidikan</h3>
                <div class="space-y-5 border-l-2 border-sharks-teal/40 pl-4 ml-1">
                    @foreach ($pendidikan as $idx => $edu)
                        <div class="relative">
                            <span class="absolute -left-[21px] top-1.5 w-2.5 h-2.5 rounded-full {{ $idx === 0 ? 'bg-sharks-teal' : 'bg-court-orange' }}"></span>
                            <h4 class="font-semibold text-chalk-white text-sm sm:text-base">{{ $edu->jurusan }}</h4>
                            <div class="text-xs font-mono text-court-orange">{{ $edu->instansi }} &bull; {{ $edu->periode }}</div>
                            <p class="text-xs sm:text-sm text-court-slate mt-1">{{ $edu->deskripsi }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PROYEK UNGGULAN & BOX SCORE --}}
    <section id="proyek" class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b border-white/10 pb-3 gap-2">
            <div>
                <div class="text-xs font-mono text-court-orange uppercase tracking-widest">// highlight reel</div>
                <h2 class="text-2xl sm:text-4xl font-display font-bold text-chalk-white uppercase">Proyek Unggulan</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="text-xs font-mono text-sharks-teal hover:text-chalk-white transition-colors inline-flex items-center gap-1">
                <span>Lihat Semua Proyek ({{ $portofolio->count() }})</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($featured as $prj)
                <article class="court-card rounded-2xl p-6 flex flex-col justify-between hover:border-court-orange/50 transition-all group">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-md bg-court-orange/15 border border-court-orange/35 text-court-orange font-display font-extrabold text-xl tracking-wider">
                                {{ $prj->singkatan ?: substr($prj->nama, 0, 3) }}
                            </span>
                            <span class="text-[11px] font-mono text-sharks-teal">{{ $prj->kategori }}</span>
                        </div>

                        <div>
                            <div class="text-[11px] font-mono text-court-muted mb-1">{{ $prj->meta ?: $prj->tahun }}</div>
                            <h3 class="text-lg font-bold text-chalk-white group-hover:text-court-orange transition-colors">
                                {{ $prj->nama }}
                            </h3>
                        </div>

                        <p class="text-xs sm:text-sm text-court-slate leading-relaxed">
                            {{ $prj->deskripsi }}
                        </p>

                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($prj->teknologi ?? [] as $tech)
                                <span class="px-2.5 py-0.5 bg-arena-navy text-chalk-white text-[11px] font-mono rounded border border-white/10">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-5 mt-5 border-t border-white/10">
                        @if ($prj->link_url)
                            <a href="{{ $prj->link_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-semibold text-court-orange hover:underline">
                                <span>{{ $prj->link_text ?: 'Lihat Detail' }}</span>
                                <span>&rarr;</span>
                            </a>
                        @else
                            <span class="text-xs font-mono text-court-muted">{{ $prj->link_text ?: 'Internal Project' }}</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Box Score Project Matrix --}}
        <div class="space-y-3 pt-2">
            <h3 class="text-lg font-display font-bold text-chalk-white uppercase tracking-wide">Box Score — Matriks Proyek</h3>
            <div class="overflow-x-auto rounded-2xl court-card">
                <table class="w-full text-left text-xs sm:text-sm min-w-[600px]">
                    <thead class="bg-arena-navy/80 border-b border-white/10 text-court-orange font-mono uppercase text-xs">
                        <tr>
                            <th class="p-4 text-center w-12">No</th>
                            <th class="p-4">Nama Proyek</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Teknologi</th>
                            <th class="p-4">Peran</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-court-slate">
                        @foreach ($portofolio as $idx => $item)
                            <tr class="hover:bg-white/[0.03] transition-colors">
                                <td class="p-4 text-center font-mono font-bold text-chalk-white">{{ $idx + 1 }}</td>
                                <td class="p-4 font-semibold text-chalk-white">{{ $item->nama }}</td>
                                <td class="p-4">{{ $item->kategori }}</td>
                                <td class="p-4 font-mono text-xs">{{ implode(', ', $item->teknologi ?? []) }}</td>
                                <td class="p-4">{{ $item->peran }}</td>
                                <td class="p-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold {{ $item->isActiveStatus() ? 'bg-court-orange/15 text-court-orange border border-court-orange/30' : 'bg-white/10 text-court-slate border border-white/15' }}">
                                        {{ $item->status ?: 'Aktif' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- 4. KONTAK & SPARING / KOLABORASI --}}
    <section id="kontak" class="space-y-8">
        <div class="border-b border-white/10 pb-3">
            <div class="text-xs font-mono text-court-orange uppercase tracking-widest">// direct pass</div>
            <h2 class="text-2xl sm:text-4xl font-display font-bold text-chalk-white uppercase">Hubungi Saya</h2>
        </div>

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

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <aside class="lg:col-span-5 court-card rounded-2xl p-6 sm:p-8 space-y-6">
                <div>
                    <h3 class="text-lg font-bold text-chalk-white">Saluran Komunikasi</h3>
                    <p class="text-xs sm:text-sm text-court-slate mt-1">
                        Terbuka untuk kolaborasi proyek web, diskusi akademik, maupun undangan sparing basket bersama SHARKS Paramadina.
                    </p>
                </div>

                <ul class="space-y-3 text-xs sm:text-sm">
                    <li class="p-3.5 rounded-xl bg-arena-navy/70 border border-white/10">
                        <span class="text-court-muted text-xs block font-mono">Email:</span>
                        <a href="mailto:{{ $pribadi->email }}" class="text-chalk-white hover:text-court-orange font-medium break-all">
                            {{ $pribadi->email }}
                        </a>
                    </li>
                    @if ($pribadi->github_url)
                        <li class="p-3.5 rounded-xl bg-arena-navy/70 border border-white/10">
                            <span class="text-court-muted text-xs block font-mono">GitHub:</span>
                            <a href="{{ $pribadi->github_url }}" target="_blank" rel="noopener noreferrer" class="text-chalk-white hover:text-court-orange font-medium">
                                {{ str_replace('https://', '', $pribadi->github_url) }}
                            </a>
                        </li>
                    @endif
                    @if ($pribadi->instagram_url)
                        <li class="p-3.5 rounded-xl bg-arena-navy/70 border border-white/10">
                            <span class="text-court-muted text-xs block font-mono">Instagram:</span>
                            <a href="{{ $pribadi->instagram_url }}" target="_blank" rel="noopener noreferrer" class="text-chalk-white hover:text-court-orange font-medium">
                                {{ str_replace('https://', '', $pribadi->instagram_url) }}
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="p-3.5 rounded-xl bg-court-orange/10 border border-court-orange/30 text-xs text-chalk-white">
                    <strong class="text-court-orange">● Status:</strong> {{ $pribadi->status_kerja }}
                </div>
            </aside>

            <div class="lg:col-span-7 court-card rounded-2xl p-6 sm:p-8">
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="source" value="home" />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nama" class="block text-xs font-medium text-chalk-white mb-1.5">Nama Lengkap *</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Andi Wijaya"
                                class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-medium text-chalk-white mb-1.5">Alamat Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@domain.com"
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
                        <textarea id="pesan" name="pesan" rows="4" required placeholder="Tuliskan detail proyek, jadwal sparing, atau pertanyaan Anda..."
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
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
