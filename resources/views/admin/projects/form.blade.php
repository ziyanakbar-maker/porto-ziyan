@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Proyek — Control Panel')
@section('header', $isEdit ? 'Edit Proyek' : 'Tambah Proyek Baru')

@section('content')
    <div class="court-card rounded-2xl p-6 sm:p-8 max-w-4xl">
        <form action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST" class="space-y-5">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="nama" class="block text-xs font-medium text-chalk-white mb-1.5">Nama Proyek *</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $project->nama) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="singkatan" class="block text-xs font-medium text-chalk-white mb-1.5">Singkatan (3 Huruf) *</label>
                    <input type="text" id="singkatan" name="singkatan" value="{{ old('singkatan', $project->singkatan) }}" required maxlength="10"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange uppercase" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="kategori" class="block text-xs font-medium text-chalk-white mb-1.5">Kategori *</label>
                    <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $project->kategori) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="peran" class="block text-xs font-medium text-chalk-white mb-1.5">Peran</label>
                    <input type="text" id="peran" name="peran" value="{{ old('peran', $project->peran) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="status" class="block text-xs font-medium text-chalk-white mb-1.5">Status *</label>
                    <input type="text" id="status" name="status" value="{{ old('status', $project->status) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="meta" class="block text-xs font-medium text-chalk-white mb-1.5">Meta / Label</label>
                    <input type="text" id="meta" name="meta" value="{{ old('meta', $project->meta) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="tahun" class="block text-xs font-medium text-chalk-white mb-1.5">Tahun</label>
                    <input type="text" id="tahun" name="tahun" value="{{ old('tahun', $project->tahun) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="urutan" class="block text-xs font-medium text-chalk-white mb-1.5">Urutan</label>
                    <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $project->urutan) }}" min="0"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-medium text-chalk-white mb-1.5">Deskripsi Proyek</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                    class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange">{{ old('deskripsi', $project->deskripsi) }}</textarea>
            </div>

            <div>
                <label for="teknologi_text" class="block text-xs font-medium text-chalk-white mb-1.5">Teknologi (Pisahkan dengan koma)</label>
                <input type="text" id="teknologi_text" name="teknologi_text" value="{{ old('teknologi_text', implode(', ', $project->teknologi ?? [])) }}" placeholder="Laravel 13, Tailwind CSS, SQLite"
                    class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
            </div>

            <div>
                <label for="fitur_kunci_text" class="block text-xs font-medium text-chalk-white mb-1.5">Fitur Kunci (Pisahkan per baris dengan Enter)</label>
                <textarea id="fitur_kunci_text" name="fitur_kunci_text" rows="4"
                    class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange">{{ old('fitur_kunci_text', implode("\n", $project->fitur_kunci ?? [])) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="link_url" class="block text-xs font-medium text-chalk-white mb-1.5">Link URL</label>
                    <input type="url" id="link_url" name="link_url" value="{{ old('link_url', $project->link_url) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="link_text" class="block text-xs font-medium text-chalk-white mb-1.5">Teks Tombol Link</label>
                    <input type="text" id="link_text" name="link_text" value="{{ old('link_text', $project->link_text) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
            </div>

            <label class="flex items-center gap-2 text-xs text-chalk-white cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured)) class="accent-orange-500" />
                <span>Tampilkan di bagian Proyek Unggulan (Beranda)</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-lg font-bold text-sm text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Proyek' }}
                </button>
                <a href="{{ route('admin.projects.index') }}" class="px-6 py-2.5 rounded-lg font-semibold text-sm text-chalk-white bg-arena-navy border border-white/15 hover:border-white/30">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
