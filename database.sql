-- =============================================================================
-- Skema Database & Seed Data Portofolio Mahasiswa (PostgreSQL / Supabase)
-- Mahasiswa : Ziyan Akbar Ramadhan (NIM: 125103088)
-- Domisili  : Tangerang Selatan, Banten
-- Organisasi: SHARKS Universitas Paramadina
-- =============================================================================

CREATE TABLE IF NOT EXISTS users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMPTZ,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMPTZ DEFAULT now(),
    updated_at TIMESTAMPTZ DEFAULT now()
);

CREATE TABLE IF NOT EXISTS tbl_data_pribadi (
    id SERIAL PRIMARY KEY,
    nim VARCHAR(30) DEFAULT '125103088',
    nama VARCHAR(150) NOT NULL,
    tagline VARCHAR(200) NOT NULL,
    bio_ringkas TEXT,
    bio_lengkap JSONB,
    status_kerja TEXT,
    domisili VARCHAR(100) DEFAULT 'Tangerang Selatan, Banten, ID',
    email VARCHAR(100) DEFAULT 'ziyan.akbar@students.paramadina.ac.id',
    github_url TEXT,
    linkedin_url TEXT,
    instagram_url TEXT,
    website_url TEXT,
    nomor_punggung VARCHAR(10) DEFAULT '08',
    posisi_basket VARCHAR(60) DEFAULT 'Guard • SHARKS Paramadina',
    badges JSONB,
    avatar VARCHAR(255) DEFAULT 'avatar-ziyan.svg',
    created_at TIMESTAMPTZ DEFAULT now(),
    updated_at TIMESTAMPTZ DEFAULT now()
);

CREATE TABLE IF NOT EXISTS tbl_portofolio (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    singkatan VARCHAR(10) DEFAULT 'PRJ',
    kategori VARCHAR(80) NOT NULL,
    meta VARCHAR(100),
    deskripsi TEXT,
    teknologi JSONB,
    peran VARCHAR(80),
    status VARCHAR(50) DEFAULT 'Aktif',
    link_url TEXT,
    link_text VARCHAR(100) DEFAULT 'Lihat Detail →',
    fitur_kunci JSONB,
    tahun VARCHAR(50),
    is_featured BOOLEAN DEFAULT TRUE,
    urutan INT DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT now(),
    updated_at TIMESTAMPTZ DEFAULT now()
);

CREATE TABLE IF NOT EXISTS tbl_pendidikan (
    id SERIAL PRIMARY KEY,
    jurusan VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    periode VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    urutan INT DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT now(),
    updated_at TIMESTAMPTZ DEFAULT now()
);

CREATE TABLE IF NOT EXISTS tbl_skill (
    id SERIAL PRIMARY KEY,
    kategori VARCHAR(50) NOT NULL,
    judul VARCHAR(100) NOT NULL,
    detail TEXT NOT NULL,
    level INT DEFAULT 85,
    urutan INT DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT now(),
    updated_at TIMESTAMPTZ DEFAULT now()
);

CREATE TABLE IF NOT EXISTS tbl_pengalaman (
    id SERIAL PRIMARY KEY,
    posisi VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    periode VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    urutan INT DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT now(),
    updated_at TIMESTAMPTZ DEFAULT now()
);

CREATE TABLE IF NOT EXISTS tbl_kontak (
    id BIGSERIAL PRIMARY KEY,
    nama TEXT NOT NULL,
    email TEXT NOT NULL,
    telepon TEXT,
    kategori VARCHAR(50) DEFAULT 'diskusi',
    layanan VARCHAR(50) DEFAULT 'web',
    pesan TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMPTZ DEFAULT now(),
    updated_at TIMESTAMPTZ DEFAULT now()
);

-- Seed Data Profil
INSERT INTO tbl_data_pribadi (
    id, nim, nama, tagline, bio_ringkas, bio_lengkap, status_kerja, domisili,
    email, github_url, linkedin_url, instagram_url, website_url,
    nomor_punggung, posisi_basket, badges, avatar
) VALUES (
    1,
    '125103088',
    'Ziyan Akbar Ramadhan',
    'Fullstack Web Developer • UI/UX Enthusiast • Student-Athlete (Basketball)',
    'Mahasiswa Teknik Informatika Universitas Paramadina (NIM 125103088) asal Tangerang Selatan sekaligus pemain basket aktif di UKM SHARKS Paramadina.',
    '["Halo! Saya Ziyan Akbar Ramadhan, mahasiswa Teknik Informatika Universitas Paramadina (NIM 125103088) yang berdomisili di Tangerang Selatan.","Di luar perkuliahan dan pengembangan aplikasi web modern, saya aktif sebagai pemain bola basket di organisasi SHARKS Universitas Paramadina.","Prinsip yang sama saya bawa ke dunia rekayasa perangkat lunak: fondasi kode yang disiplin, kolaborasi tim yang efektif, serta eksekusi solusi digital yang responsif."]'::jsonb,
    'Terbuka untuk kolaborasi proyek web, magang software development, dan sparing/turnamen basket kampus.',
    'Tangerang Selatan, Banten, ID',
    'ziyan.akbar@students.paramadina.ac.id',
    'https://github.com/ziyanakbar',
    'https://linkedin.com/in/ziyan-akbar-ramadhan',
    'https://instagram.com/ziyanakbar',
    'https://ziyanakbar.my.id',
    '08',
    'Guard • SHARKS Paramadina',
    '["# SHARKS Paramadina", "# Basketball Athlete", "# Fullstack Web Dev", "# NIM 125103088"]'::jsonb,
    'avatar-ziyan.svg'
) ON CONFLICT (id) DO NOTHING;

-- Seed Data Proyek
INSERT INTO tbl_portofolio (id, nama, singkatan, kategori, meta, deskripsi, teknologi, peran, status, link_url, link_text, fitur_kunci, tahun, is_featured, urutan) VALUES
(1, 'SHARKS Roster & Scrimmage Tracker', 'SHK', 'Sports Web App', 'SHARKS Paramadina • Placeholder', 'Platform web internal untuk pencatatan statistik latihan, jadwal scrimmage, daftar roster pemain, dan rekap skor kuarter tim basket SHARKS Universitas Paramadina.', '["Laravel 13","Tailwind CSS","SQLite","Blade"]'::jsonb, 'Lead Developer', 'Aktif', 'https://github.com/ziyanakbar/sharks-tracker', 'Buka Repositori', '["Manajemen daftar roster pemain, nomor punggung, dan posisi.","Pencatatan jadwal latihan rutin & hasil pertandingan persahabatan.","Ringkasan poin kuarter (Q1-Q4) dan catatan evaluasi tim."]'::jsonb, '2026 - Sekarang', TRUE, 1),
(2, 'Tangsel Hoops Court Finder', 'THC', 'Community Platform', 'Tangerang Selatan • Placeholder', 'Direktori interaktif lapangan basket indoor & outdoor di area Tangerang Selatan lengkap dengan informasi jam operasional, jenis permukaan lapangan, dan jadwal main bareng.', '["JavaScript","Tailwind CSS","REST API","Maps UI"]'::jsonb, 'Frontend Developer', 'Aktif', 'https://github.com/ziyanakbar/tangsel-hoops', 'Lihat Demo', '["Filter lapangan berdasarkan area (BSD, Bintaro, Pamulang, Ciputat).","Informasi fasilitas, pencahayaan malam, dan biaya sewa lapangan.","Jadwal komunitas mabar mingguan di Tangerang Selatan."]'::jsonb, '2026', TRUE, 2),
(3, 'ShotChart & BoxScore Analyzer', 'SBA', 'Sports Analytics', 'Proyek Akademik • Placeholder', 'Aplikasi pencatat statistik pertandingan bola basket (Points, Assists, Rebounds, Field Goal %) untuk membantu evaluasi akurasi tembakan pemain tiap kuarter.', '["PHP","PostgreSQL","Chart UI","HTML5"]'::jsonb, 'Fullstack Developer', 'Selesai', 'https://github.com/ziyanakbar/shotchart-analyzer', 'Buka Repositori', '["Perhitungan otomatis FG%, 3PT%, FT%, dan rasio Assist-to-Turnover.","Ekspor ringkasan box score pertandingan dalam format tabel.","Visualisasi zona tembakan efektif per kuarter."]'::jsonb, '2025', TRUE, 3),
(4, 'Portofolio Digital Ziyan Akbar', 'ZAR', 'Personal Website', 'Pemrograman Web • 2026', 'Website portofolio personal bertema Arena Hardwood & Scoreboard untuk menampilkan profil akademik, kiprah di SHARKS Paramadina, serta formulir kontak terintegrasi database.', '["Laravel 13","Vite","Tailwind v4","SQLite"]'::jsonb, 'Creator', 'Aktif', '', 'Sedang Dilihat', '["Desain Court Vision & Arena Scoreboard yang responsif.","Integrasi Eloquent ORM untuk profil, proyek, skill, dan kontak.","Validasi form server-side dengan proteksi CSRF Laravel."]'::jsonb, '2026', FALSE, 4)
ON CONFLICT (id) DO NOTHING;

-- Seed Data Pendidikan
INSERT INTO tbl_pendidikan (id, jurusan, instansi, periode, deskripsi, urutan) VALUES
(1, 'S1 Teknik Informatika (NIM: 125103088)', 'Universitas Paramadina', '2025 - Sekarang', 'Fokus pengembangan aplikasi web modern, algoritma pemrograman, desain antarmuka, serta aktif berprestasi di UKM Basket SHARKS Paramadina.', 1),
(2, 'Jurusan IPA / MIPA (Placeholder)', 'SMA Negeri Placeholder Tangerang Selatan', '2022 - 2025', 'Aktif di ekstrakurikuler bola basket sekolah, berpartisipasi dalam kompetisi liga pelajar tingkat Tangerang Selatan, dan mendalami dasar teknologi informasi.', 2)
ON CONFLICT (id) DO NOTHING;

-- Seed Data Skill
INSERT INTO tbl_skill (id, kategori, judul, detail, level, urutan) VALUES
(1, 'spesialisasi', 'Court Vision & Playmaking', 'Ball-handling cepat, pembacaan tempo permainan (fast-break), akurasi passing, dan eksekusi perimeter shooting.', 92, 1),
(2, 'spesialisasi', 'Defense & Agility', 'Man-to-man perimeter defense, transisi bertahan cepat, komunikasi rotasi tim, dan stamina kuarter penuh.', 88, 2),
(3, 'spesialisasi', 'Web Development (Placeholder)', 'Laravel, PHP, HTML5 Semantic, Tailwind CSS, JavaScript, dan pengelolaan RESTful routing.', 85, 3),
(4, 'spesialisasi', 'UI/UX & Database (Placeholder)', 'Desain layout responsif di Figma, struktur relasional SQLite / PostgreSQL, dan kontrol versi Git.', 82, 4),
(5, 'metodologi', 'Q1 — Scouting & Perencanaan', 'Menganalisis kebutuhan sistem maupun strategi lawan sebelum mengeksekusi rencana di lapangan.', 90, 1),
(6, 'metodologi', 'Q2 — Eksekusi Fundamental', 'Membangun fondasi kode yang bersih dan terstruktur selayaknya footwork serta teknik dasar basket yang disiplin.', 88, 2),
(7, 'metodologi', 'Q3 — Komunikasi & Kolaborasi Tim', 'Berkoordinasi erat seperti skema pick-and-roll bersama rekan tim di SHARKS Paramadina maupun tim developer.', 93, 3),
(8, 'metodologi', 'Q4 — Evaluasi & Clutch Finish', 'Melakukan pengujian menyeluruh, perbaikan bug di menit krusial, dan memastikan hasil akhir siap tampil maksimal.', 89, 4)
ON CONFLICT (id) DO NOTHING;

-- Seed Data Pengalaman
INSERT INTO tbl_pengalaman (id, posisi, instansi, periode, deskripsi, urutan) VALUES
(1, 'Player & Roster Aktif Bola Basket', 'SHARKS Universitas Paramadina', '2025 - Sekarang', 'Berlatih rutin, mewakili tim basket kampus dalam laga persahabatan & turnamen mahasiswa Jabodetabek, serta membangun chemistry dan strategi transisi cepat di lapangan.', 1),
(2, 'Koordinator Strategi & Latihan Fisik (Placeholder)', 'Komunitas Basket Tangerang Selatan', '2024 - Sekarang', 'Menginisiasi sesi latihan fundamental ball-handling, shooting drill, dan scrimmage mingguan antar pelajar/mahasiswa di Tangerang Selatan.', 2),
(3, 'Junior Web Developer (Placeholder)', 'Proyek Mandiri & Akademik Informatika', '2025 - Sekarang', 'Merancang antarmuka responsif dan sistem informasi berbasis Laravel & Tailwind CSS untuk kebutuhan tugas kuliah dan organisasi kampus.', 3)
ON CONFLICT (id) DO NOTHING;
