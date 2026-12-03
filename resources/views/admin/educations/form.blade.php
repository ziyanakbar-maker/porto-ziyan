@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Pendidikan — Control Panel')
@section('header', $isEdit ? 'Edit Pendidikan' : 'Tambah Pendidikan Baru')

@section('content')
    <div class="court-card rounded-2xl p-6 sm:p-8 max-w-2xl">
        <form action="{{ $isEdit ? route('admin.educations.update', $education) : route('admin.educations.store') }}" method="POST" class="space-y-5">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="jurusan" class="block text-xs font-medium text-chalk-white mb-1.5">Jurusan / Program *</label>
                <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $education->jurusan) }}" required
                    class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="instansi" class="block text-xs font-medium text-chalk-white mb-1.5">Instansi / Sekolah *</label>
                    <input type="text" id="instansi" name="instansi" value="{{ old('instansi', $education->instansi) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="periode" class="block text-xs font-medium text-chalk-white mb-1.5">Periode *</label>
                    <input type="text" id="periode" name="periode" value="{{ old('periode', $education->periode) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-medium text-chalk-white mb-1.5">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                    class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange">{{ old('deskripsi', $education->deskripsi) }}</textarea>
            </div>

            <div>
                <label for="urutan" class="block text-xs font-medium text-chalk-white mb-1.5">Urutan</label>
                <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $education->urutan) }}" min="0"
                    class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-lg font-bold text-sm text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pendidikan' }}
                </button>
                <a href="{{ route('admin.educations.index') }}" class="px-6 py-2.5 rounded-lg font-semibold text-sm text-chalk-white bg-arena-navy border border-white/15 hover:border-white/30">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
