@extends('layouts.admin')

@section('title', 'Pesan Masuk — Control Panel')
@section('header', 'Inbox Pesan & Sparing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs font-mono">
            <a href="{{ route('admin.messages.index', ['filter' => 'all']) }}"
               class="px-3.5 py-2 rounded-lg border {{ $filter === 'all' ? 'bg-court-orange text-arena-navy border-court-orange font-bold' : 'bg-arena-surface text-court-slate border-white/10 hover:text-chalk-white' }}">
                Semua Pesan
            </a>
            <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}"
               class="px-3.5 py-2 rounded-lg border {{ $filter === 'unread' ? 'bg-court-orange text-arena-navy border-court-orange font-bold' : 'bg-arena-surface text-court-slate border-white/10 hover:text-chalk-white' }}">
                Belum Dibaca ({{ $unreadCount }})
            </a>
        </div>
    </div>

    <div class="overflow-x-auto rounded-2xl court-card">
        <table class="w-full text-left text-xs sm:text-sm min-w-[680px]">
            <thead class="bg-arena-navy/80 border-b border-white/10 text-court-orange font-mono uppercase text-xs">
                <tr>
                    <th class="p-4">Status</th>
                    <th class="p-4">Pengirim</th>
                    <th class="p-4">Kategori &amp; Bidang</th>
                    <th class="p-4">Pesan</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-court-slate">
                @forelse ($messages as $message)
                    <tr class="hover:bg-white/[0.03]">
                        <td class="p-4">
                            <span class="px-2.5 py-0.5 rounded text-[11px] font-mono {{ $message->is_read ? 'bg-white/10 text-court-slate' : 'bg-court-orange/20 text-court-orange font-bold' }}">
                                {{ $message->is_read ? 'Dibaca' : 'Baru' }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="font-semibold text-chalk-white">{{ $message->nama }}</div>
                            <div class="text-xs font-mono text-court-muted">{{ $message->email }}</div>
                        </td>
                        <td class="p-4 font-mono text-xs">
                            <span class="text-sharks-teal uppercase">{{ $message->kategori }}</span> &bull; {{ $message->layanan }}
                        </td>
                        <td class="p-4 max-w-xs truncate">{{ $message->pesan }}</td>
                        <td class="p-4 text-right space-x-2">
                            <a href="{{ route('admin.messages.show', $message) }}" class="inline-block px-3 py-1 rounded text-xs font-mono text-sharks-teal border border-sharks-teal/30 hover:bg-sharks-teal/15">Buka</a>
                            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded text-xs font-mono text-rose-300 border border-rose-500/30 hover:bg-rose-950/50 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-court-muted">Tidak ada pesan untuk ditampilkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
