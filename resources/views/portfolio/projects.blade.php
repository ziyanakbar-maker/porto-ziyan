@extends('layouts.app')

@section('title', $pribadi->nama . ' — Proyek & Box Score')

@section('content')
    <section class="pt-4 sm:pt-8 space-y-4">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold text-court-orange bg-court-orange/10 border border-court-orange/30">
            // highlight reel &amp; box score
        </div>
        <h1 class="text-3xl sm:text-5xl font-display font-extrabold tracking-tight text-chalk-white uppercase">
            Proyek &amp; Pengalaman Karya
        </h1>
        <p class="text-sm sm:text-base text-court-slate max-w-3xl leading-relaxed">
            Dokumentasi proyek pengembangan web, sports analytics, serta inisiatif komunitas basket di Tangerang Selatan dan SHARKS Universitas Paramadina.
        </p>
    </section>

    <section id="table-section" class="space-y-4">
        <div class="border-b border-white/10 pb-3">
            <div class="text-xs font-mono text-court-orange uppercase tracking-widest">// tabel data proyek</div>
            <h2 class="text-2xl sm:text-3xl font-display font-bold text-chalk-white uppercase">Matriks Spesifikasi Proyek</h2>
        </div>

        <div class="overflow-x-auto rounded-2xl court-card">
            <table class="w-full text-left text-xs sm:text-sm min-w-[680px]">
                <thead class="bg-arena-navy/80 border-b border-white/10 text-court-orange font-mono uppercase text-xs">
                    <tr>
                        <th class="p-4 text-center w-12">No</th>
                        <th class="p-4">Nama Proyek</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Tech Stack</th>
                        <th class="p-4">Peran</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi / Link</th>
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
                            <td class="p-4">
                                @if ($item->link_url)
                                    <a href="{{ $item->link_url }}" target="_blank" rel="noopener noreferrer" class="text-sharks-teal underline hover:text-chalk-white">
                                        {{ $item->link_text ?: 'Lihat Detail →' }}
                                    </a>
                                @else
                                    <span class="text-court-muted">{{ $item->link_text ?: '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section id="detail-proyek" class="space-y-6">
        <div class="border-b border-white/10 pb-3">
            <div class="text-xs font-mono text-sharks-teal uppercase tracking-widest">// rincian fitur</div>
            <h2 class="text-2xl sm:text-3xl font-display font-bold text-chalk-white uppercase">Highlight Fitur Unggulan</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($portofolio as $project)
                @if (! empty($project->fitur_kunci))
                    <article class="court-card rounded-2xl p-6 flex flex-col gap-4 hover:border-court-orange/45 transition-all">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded text-xs font-mono font-semibold bg-court-orange/15 text-court-orange border border-court-orange/30">
                                {{ $project->kategori }}
                            </span>
                            <span class="text-xs text-court-muted font-mono">{{ $project->tahun ?: '2026' }}</span>
                        </div>

                        <h3 class="text-lg font-bold text-chalk-white">{{ $project->nama }}</h3>
                        <p class="text-xs sm:text-sm text-court-slate leading-relaxed">{{ $project->deskripsi }}</p>

                        <div class="space-y-2">
                            <strong class="text-xs text-sharks-teal font-mono uppercase tracking-wider block">Fitur Kunci:</strong>
                            <ul class="list-disc list-inside text-xs sm:text-sm text-court-slate space-y-1">
                                @foreach ($project->fitur_kunci as $fitur)
                                    <li>{{ $fitur }}</li>
                                @endforeach
                            </ul>
                        </div>

                        @if ($project->link_url)
                            <div class="mt-auto pt-3">
                                <a href="{{ $project->link_url }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg font-semibold text-xs sm:text-sm text-chalk-white bg-arena-navy border border-white/15 hover:border-court-orange transition-all">
                                    <span>{{ $project->link_text ?: 'Kunjungi Repositori' }}</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </article>
                @endif
            @endforeach
        </div>
    </section>

    <section class="court-card court-card-accent rounded-2xl text-center px-6 py-10 space-y-4">
        <h2 class="text-2xl font-display font-bold text-chalk-white uppercase">Ingin Kolaborasi Proyek atau Sparing Basket?</h2>
        <p class="text-xs sm:text-sm text-court-slate max-w-xl mx-auto">
            Kirimkan pesan melalui formulir kontak untuk diskusi pengembangan web atau jadwal pertandingan persahabatan.
        </p>
        <div>
            <a href="{{ route('contact.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg font-bold text-sm text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow">
                <span>Menuju Formulir Kontak &rarr;</span>
            </a>
        </div>
    </section>
@endsection
