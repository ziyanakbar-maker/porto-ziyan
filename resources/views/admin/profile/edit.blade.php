@extends('layouts.admin')

@section('title', 'Edit Profil & Atlet — Control Panel')
@section('header', 'Profil & Identitas Atlet')

@section('content')
    <div class="court-card rounded-2xl p-6 sm:p-8 max-w-4xl">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nama" class="block text-xs font-medium text-chalk-white mb-1.5">Nama Lengkap *</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $profile->nama) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="nim" class="block text-xs font-medium text-chalk-white mb-1.5">NIM *</label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim', $profile->nim) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="domisili" class="block text-xs font-medium text-chalk-white mb-1.5">Domisili *</label>
                    <input type="text" id="domisili" name="domisili" value="{{ old('domisili', $profile->domisili) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="nomor_punggung" class="block text-xs font-medium text-chalk-white mb-1.5">Nomor Punggung *</label>
                    <input type="text" id="nomor_punggung" name="nomor_punggung" value="{{ old('nomor_punggung', $profile->nomor_punggung) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="posisi_basket" class="block text-xs font-medium text-chalk-white mb-1.5">Posisi / Tim Basket *</label>
                    <input type="text" id="posisi_basket" name="posisi_basket" value="{{ old('posisi_basket', $profile->posisi_basket) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
            </div>

            <div>
                <label for="tagline" class="block text-xs font-medium text-chalk-white mb-1.5">Tagline / Role Utama *</label>
                <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline) }}" required
                    class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
            </div>

            <div>
                <label for="bio_ringkas" class="block text-xs font-medium text-chalk-white mb-1.5">Bio Ringkas (Hero)</label>
                <textarea id="bio_ringkas" name="bio_ringkas" rows="3"
                    class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange">{{ old('bio_ringkas', $profile->bio_ringkas) }}</textarea>
            </div>

            <div>
                <label for="bio_lengkap_text" class="block text-xs font-medium text-chalk-white mb-1.5">Bio Lengkap (Pisahkan paragraf dengan Enter)</label>
                <textarea id="bio_lengkap_text" name="bio_lengkap_text" rows="5"
                    class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange">{{ old('bio_lengkap_text', implode("\n", $profile->bio_lengkap ?? [])) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="badges_text" class="block text-xs font-medium text-chalk-white mb-1.5">Badges (Pisahkan dengan koma)</label>
                    <input type="text" id="badges_text" name="badges_text" value="{{ old('badges_text', implode(', ', $profile->badges ?? [])) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="status_kerja" class="block text-xs font-medium text-chalk-white mb-1.5">Status Ketersediaan</label>
                    <input type="text" id="status_kerja" name="status_kerja" value="{{ old('status_kerja', $profile->status_kerja) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-medium text-chalk-white mb-1.5">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="github_url" class="block text-xs font-medium text-chalk-white mb-1.5">GitHub URL</label>
                    <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $profile->github_url) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="instagram_url" class="block text-xs font-medium text-chalk-white mb-1.5">Instagram URL</label>
                    <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $profile->instagram_url) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="linkedin_url" class="block text-xs font-medium text-chalk-white mb-1.5">LinkedIn URL</label>
                    <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="avatar" class="block text-xs font-medium text-chalk-white mb-1.5">Path Avatar Saat Ini</label>
                    <input type="text" id="avatar" name="avatar" value="{{ old('avatar', $profile->avatar) }}"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange" />
                </div>
                <div>
                    <label for="avatar_file" class="block text-xs font-medium text-chalk-white mb-1.5">Upload Avatar Baru (Opsional)</label>
                    <input type="file" id="avatar_file" name="avatar_file" accept=".jpg,.jpeg,.png,.webp,.svg"
                        class="w-full px-3 py-2 bg-arena-navy border border-white/15 rounded-lg text-court-slate text-xs" />
                </div>
            </div>

            <button type="submit" class="px-6 py-3 rounded-lg font-bold text-sm text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow cursor-pointer">
                Simpan Perubahan Profil
            </button>
        </form>
    </div>
@endsection
