@extends('layouts.admin')

@section('title', 'Kelola Pendidikan — Control Panel')
@section('header', 'Riwayat Pendidikan')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-xs sm:text-sm text-court-slate">Kelola riwayat akademik kampus dan sekolah.</p>
        <a href="{{ route('admin.educations.create') }}" class="px-4 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow">
            + Tambah Pendidikan
        </a>
    </div>

    <div class="overflow-x-auto rounded-2xl court-card">
        <table class="w-full text-left text-xs sm:text-sm min-w-[640px]">
            <thead class="bg-arena-navy/80 border-b border-white/10 text-court-orange font-mono uppercase text-xs">
                <tr>
                    <th class="p-4">Urutan</th>
                    <th class="p-4">Jurusan / Program</th>
                    <th class="p-4">Instansi</th>
                    <th class="p-4">Periode</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-court-slate">
                @forelse ($educations as $edu)
                    <tr class="hover:bg-white/[0.03]">
                        <td class="p-4 font-mono text-chalk-white">{{ $edu->urutan }}</td>
                        <td class="p-4 font-semibold text-chalk-white">{{ $edu->jurusan }}</td>
                        <td class="p-4">{{ $edu->instansi }}</td>
                        <td class="p-4 font-mono text-xs text-sharks-teal">{{ $edu->periode }}</td>
                        <td class="p-4 text-right space-x-2">
                            <a href="{{ route('admin.educations.edit', $edu) }}" class="inline-block px-3 py-1 rounded text-xs font-mono text-sharks-teal border border-sharks-teal/30 hover:bg-sharks-teal/15">Edit</a>
                            <form action="{{ route('admin.educations.destroy', $edu) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus data pendidikan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded text-xs font-mono text-rose-300 border border-rose-500/30 hover:bg-rose-950/50 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-court-muted">Belum ada data pendidikan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
