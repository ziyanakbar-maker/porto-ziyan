@extends('layouts.admin')

@section('title', 'Kelola Proyek — Control Panel')
@section('header', 'Proyek Portofolio')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-xs sm:text-sm text-court-slate">Kelola daftar proyek yang tampil di halaman Beranda dan Proyek.</p>
        <a href="{{ route('admin.projects.create') }}" class="px-4 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow">
            + Tambah Proyek
        </a>
    </div>

    <div class="overflow-x-auto rounded-2xl court-card">
        <table class="w-full text-left text-xs sm:text-sm min-w-[680px]">
            <thead class="bg-arena-navy/80 border-b border-white/10 text-court-orange font-mono uppercase text-xs">
                <tr>
                    <th class="p-4">Urutan</th>
                    <th class="p-4">Nama Proyek</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Featured</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-court-slate">
                @forelse ($projects as $project)
                    <tr class="hover:bg-white/[0.03]">
                        <td class="p-4 font-mono text-chalk-white">{{ $project->urutan }}</td>
                        <td class="p-4">
                            <div class="font-semibold text-chalk-white">{{ $project->nama }}</div>
                            <div class="text-xs font-mono text-court-muted">{{ $project->singkatan }} &bull; {{ $project->peran }}</div>
                        </td>
                        <td class="p-4">{{ $project->kategori }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-0.5 rounded text-[11px] font-mono bg-court-orange/15 text-court-orange border border-court-orange/30">
                                {{ $project->status }}
                            </span>
                        </td>
                        <td class="p-4 font-mono text-xs">{{ $project->is_featured ? 'Ya' : 'Tidak' }}</td>
                        <td class="p-4 text-right space-x-2">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="inline-block px-3 py-1 rounded text-xs font-mono text-sharks-teal border border-sharks-teal/30 hover:bg-sharks-teal/15">Edit</a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus proyek ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded text-xs font-mono text-rose-300 border border-rose-500/30 hover:bg-rose-950/50 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-court-muted">Belum ada data proyek.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
