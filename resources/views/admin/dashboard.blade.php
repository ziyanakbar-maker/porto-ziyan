@extends('layouts.admin')

@section('title', 'Dashboard — Control Panel')
@section('header', 'Scoreboard Overview')

@section('content')
    {{-- KPI Scoreboard --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="court-card rounded-2xl p-5 space-y-1">
            <div class="text-xs font-mono text-court-muted uppercase">Total Proyek</div>
            <div class="text-3xl font-display font-extrabold text-chalk-white">{{ $stats['projects'] }}</div>
            <div class="text-xs text-court-orange font-mono">{{ $stats['featured_projects'] }} Unggulan</div>
        </div>
        <div class="court-card rounded-2xl p-5 space-y-1">
            <div class="text-xs font-mono text-court-muted uppercase">Skill &amp; Game Plan</div>
            <div class="text-3xl font-display font-extrabold text-chalk-white">{{ $stats['skills'] }}</div>
            <div class="text-xs text-sharks-teal font-mono">Court &amp; Code</div>
        </div>
        <div class="court-card rounded-2xl p-5 space-y-1">
            <div class="text-xs font-mono text-court-muted uppercase">Pendidikan &amp; Pengalaman</div>
            <div class="text-3xl font-display font-extrabold text-chalk-white">{{ $stats['educations'] + $stats['experiences'] }}</div>
            <div class="text-xs text-court-slate font-mono">{{ $stats['experiences'] }} Org &bull; {{ $stats['educations'] }} Edu</div>
        </div>
        <div class="court-card rounded-2xl p-5 space-y-1">
            <div class="text-xs font-mono text-court-muted uppercase">Pesan Masuk</div>
            <div class="text-3xl font-display font-extrabold text-chalk-white">{{ $stats['messages'] }}</div>
            <div class="text-xs text-court-orange font-mono">{{ $stats['unread_messages'] }} Belum Dibaca</div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="court-card rounded-2xl p-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-chalk-white">Aksi Cepat</h2>
            <p class="text-xs text-court-slate">Kelola data portofolio {{ $profile->nama }} (NIM {{ $profile->nim }}).</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.profile.edit') }}" class="px-4 py-2 rounded-lg text-xs font-bold bg-arena-navy border border-white/15 text-chalk-white hover:border-court-orange">Edit Profil</a>
            <a href="{{ route('admin.projects.create') }}" class="px-4 py-2 rounded-lg text-xs font-bold bg-court-orange text-arena-navy hover:bg-orange-400">+ Tambah Proyek</a>
            <a href="{{ route('admin.skills.create') }}" class="px-4 py-2 rounded-lg text-xs font-bold bg-arena-navy border border-white/15 text-chalk-white hover:border-sharks-teal">+ Tambah Skill</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Messages --}}
        <div class="court-card rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-chalk-white">Pesan Kontak Terbaru</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-mono text-sharks-teal hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse ($recentMessages as $msg)
                    <a href="{{ route('admin.messages.show', $msg) }}" class="block p-3.5 rounded-xl bg-arena-navy/70 border border-white/10 hover:border-court-orange/50 transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-sm text-chalk-white">{{ $msg->nama }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono {{ $msg->is_read ? 'bg-white/10 text-court-slate' : 'bg-court-orange/20 text-court-orange font-bold' }}">
                                {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                            </span>
                        </div>
                        <div class="text-xs font-mono text-sharks-teal mt-0.5">{{ strtoupper($msg->kategori) }} &bull; {{ $msg->email }}</div>
                        <p class="text-xs text-court-slate mt-1 line-clamp-1">{{ $msg->pesan }}</p>
                    </a>
                @empty
                    <p class="text-xs text-court-muted">Belum ada pesan masuk.</p>
                @endforelse
            </div>
        </div>

        {{-- Projects Overview --}}
        <div class="court-card rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-chalk-white">Daftar Proyek</h2>
                <a href="{{ route('admin.projects.index') }}" class="text-xs font-mono text-sharks-teal hover:underline">Kelola &rarr;</a>
            </div>
            <div class="space-y-3">
                @foreach ($projects as $prj)
                    <div class="p-3.5 rounded-xl bg-arena-navy/70 border border-white/10 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-semibold text-sm text-chalk-white">{{ $prj->nama }}</div>
                            <div class="text-xs font-mono text-court-slate">{{ $prj->kategori }} &bull; {{ $prj->status }}</div>
                        </div>
                        <a href="{{ route('admin.projects.edit', $prj) }}" class="px-3 py-1 rounded text-xs font-mono text-court-orange border border-court-orange/30 hover:bg-court-orange/15">
                            Edit
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
