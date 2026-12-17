@extends('layouts.app')

@section('title', $pribadi->nama . ' — Form Pesanan & Wilayah API')

@section('content')
    <section class="pt-4 sm:pt-8 space-y-4">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold text-court-orange bg-court-orange/10 border border-court-orange/30">
            // unit 1 • third-party api integration
        </div>
        <h1 class="text-3xl sm:text-5xl font-display font-extrabold tracking-tight text-chalk-white uppercase">
            Form Pesanan Souvenir
        </h1>
        <p class="text-sm sm:text-base text-court-slate max-w-3xl leading-relaxed">
            Integrasi API Wilayah Indonesia (<code class="text-sharks-teal font-mono text-xs">emsifa/api-wilayah-indonesia</code>) untuk pilihan berjenjang Provinsi dan Kota/Kabupaten secara dinamis.
        </p>
    </section>

    @if ($apiError)
        <div class="p-4 rounded-xl border bg-amber-950/50 border-amber-500/40 text-amber-200 flex items-center gap-3">
            <span class="text-lg font-bold">!</span>
            <p class="text-sm">Layanan API Wilayah Indonesia sedang tidak dapat dijangkau. Aplikasi tetap berjalan dengan daftar wilayah cadangan (kosong).</p>
        </div>
    @endif

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <article class="lg:col-span-7 court-card court-card-accent rounded-2xl p-6 sm:p-8">
            <div class="text-xs font-mono text-sharks-teal uppercase tracking-wider mb-1">// form pesanan bertingkat</div>
            <h2 class="text-xl font-bold text-chalk-white mb-6">Data Pengiriman Penerima</h2>

            <form id="form-pesanan" class="space-y-5" onsubmit="event.preventDefault(); tampilkanRingkasan();">
                <div>
                    <label for="nama" class="block text-xs font-medium text-chalk-white mb-1.5">Nama Penerima *</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Contoh: Ziyan Akbar Ramadhan"
                        required
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange"
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="provinsi" class="block text-xs font-medium text-chalk-white mb-1.5">Provinsi *</label>
                        <select
                            id="provinsi"
                            name="provinsi"
                            required
                            class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange"
                        >
                            <option value="">Pilih provinsi</option>
                            @foreach ($provinsi as $p)
                                <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="kota" class="block text-xs font-medium text-chalk-white mb-1.5">Kota / Kabupaten *</label>
                        <select
                            id="kota"
                            name="kota"
                            required
                            class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange"
                        >
                            <option value="">Pilih kota</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="item" class="block text-xs font-medium text-chalk-white mb-1.5">Item Souvenir / Merchandise</label>
                    <select
                        id="item"
                        name="item"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange"
                    >
                        <option value="Jersey SHARKS Paramadina #08">Jersey SHARKS Paramadina #08 — Rp 185.000</option>
                        <option value="Kaos Paramadina Tech">Kaos Paramadina Tech — Rp 110.000</option>
                        <option value="Tumbler Paramadina 500ml">Tumbler Paramadina 500ml — Rp 95.000</option>
                    </select>
                </div>

                <div>
                    <label for="catatan" class="block text-xs font-medium text-chalk-white mb-1.5">Alamat Lengkap &amp; Catatan</label>
                    <textarea
                        id="catatan"
                        name="catatan"
                        rows="3"
                        placeholder="Contoh: Jl. Gatot Subroto Kav. 97, Jakarta Selatan"
                        class="w-full px-4 py-2.5 bg-arena-navy border border-white/15 rounded-lg text-chalk-white text-sm focus:outline-none focus:border-court-orange"
                    ></textarea>
                </div>

                <button
                    type="submit"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-lg font-bold text-sm text-arena-navy bg-court-orange hover:bg-orange-400 transition-all shadow-orange-glow cursor-pointer"
                >
                    <span>Simpan Ringkasan Pesanan</span>
                    <span>&rarr;</span>
                </button>
            </form>
        </article>

        <aside class="lg:col-span-5 space-y-6">
            <div class="court-card rounded-2xl p-6 space-y-4">
                <div class="text-xs font-mono text-court-orange uppercase tracking-wider">// status integrasi api</div>
                <h3 class="text-lg font-bold text-chalk-white">Endpoint Wilayah Aktif</h3>
                <ul class="space-y-2.5 text-xs font-mono text-court-slate">
                    <li class="p-3 rounded-lg bg-arena-navy/70 border border-white/10">
                        <span class="text-sharks-teal block mb-1">GET /pesan</span>
                        Mengambil daftar provinsi dari <span class="text-chalk-white">provinces.json</span> ({{ count($provinsi) }} provinsi termuat).
                    </li>
                    <li class="p-3 rounded-lg bg-arena-navy/70 border border-white/10">
                        <span class="text-sharks-teal block mb-1">GET /pesan/kota/{id}</span>
                        Memuat daftar kota/kabupaten secara asinkron saat dropdown provinsi berubah.
                    </li>
                </ul>
            </div>

            <div id="ringkasan-pesanan" class="hidden court-card rounded-2xl p-6 space-y-3 border-emerald-500/40 bg-emerald-950/20">
                <div class="text-xs font-mono text-emerald-400 uppercase tracking-wider">// ringkasan pesanan</div>
                <p id="ringkasan-teks" class="text-sm text-chalk-white leading-relaxed"></p>
            </div>
        </aside>
    </section>

    <script>
        document.getElementById('provinsi').addEventListener('change', async function () {
            const kota = document.getElementById('kota');
            if (!this.value) {
                kota.innerHTML = '<option value="">Pilih kota</option>';
                return;
            }

            kota.innerHTML = '<option value="">Memuat...</option>';
            try {
                const res = await fetch('/pesan/kota/' + encodeURIComponent(this.value));
                const data = await res.json();
                kota.innerHTML = '<option value="">Pilih kota</option>';
                data.forEach(k => {
                    const opt = document.createElement('option');
                    opt.value = k.id;
                    opt.textContent = k.name;
                    kota.appendChild(opt);
                });
            } catch (err) {
                kota.innerHTML = '<option value="">Gagal memuat kota</option>';
            }
        });

        function tampilkanRingkasan() {
            const nama = document.getElementById('nama').value.trim();
            const provEl = document.getElementById('provinsi');
            const kotaEl = document.getElementById('kota');
            const item = document.getElementById('item').value;
            const provText = provEl.options[provEl.selectedIndex]?.text || '-';
            const kotaText = kotaEl.options[kotaEl.selectedIndex]?.text || '-';

            const box = document.getElementById('ringkasan-pesanan');
            const teks = document.getElementById('ringkasan-teks');
            teks.textContent = `Pesanan "${item}" atas nama ${nama} tujuan ${kotaText}, ${provText} siap diproses.`;
            box.classList.remove('hidden');
        }
    </script>
@endsection
