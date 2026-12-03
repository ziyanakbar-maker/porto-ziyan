@extends('layouts.admin')

@section('title', 'Kelola Pengalaman — Control Panel')
@section('header', 'Pengalaman & Organisasi')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-xs sm:text-sm text-court-slate">Kelola riwayat organisasi (seperti SHARKS Paramadina) dan pengalaman kerja.</p>
        <a href="{{ route('admin.experiences.create') }}" class="px-4 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow">
            + Tambah Pengalaman
        </a>
    </div>

    <div class="overflow-x-auto rounded-2xl court-card">
        <table class="w-full text-left text-xs sm:text-sm min-w-[640px]">
            <thead class="bg-arena-navy/80 border-b border-white/10 text-court-orange font-mono uppercase text-xs">
                <tr>
                    <th class="p-4">Urutan</th>
                    <th class="p-4">Posisi / Peran</th>
                    <th class="p-4">Instansi / Organisasi</th>
                    <th class="p-4">Periode</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-court-slate">
                @forelse ($experiences as $exp)
                    <tr class="hover:bg-white/[0.03]">
                        <td class="p-4 font-mono text-chalk-white">{{ $exp->urutan }}</td>
                        <td class="p-4 font-semibold text-chalk-white">{{ $exp->posisi }}</td>
                        <td class="p-4">{{ $exp->instansi }}</td>
                        <td class="p-4 font-mono text-xs text-sharks-teal">{{ $exp->periode }}</td>
                        <td class="p-4 text-right space-x-2">
                            <a href="{{ route('admin.experiences.edit', $exp) }}" class="inline-block px-3 py-1 rounded text-xs font-mono text-sharks-teal border border-sharks-teal/30 hover:bg-sharks-teal/15">Edit</a>
                            <form action="{{ route('admin.experiences.destroy', $exp) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus pengalaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded text-xs font-mono text-rose-300 border border-rose-500/30 hover:bg-rose-950/50 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-court-muted">Belum ada data pengalaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
