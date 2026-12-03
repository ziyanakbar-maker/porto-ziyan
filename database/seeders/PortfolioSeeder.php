<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    /**
     * Seed the portfolio tables with Ziyan Akbar Ramadhan's dataset.
     */
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['id' => 1],
            [
                'nim' => '125103088',
                'nama' => 'Ziyan Akbar Ramadhan',
                'tagline' => 'Fullstack Web Developer • UI/UX Enthusiast • Student-Athlete (Basketball)',
                'bio_ringkas' => 'Mahasiswa Teknik Informatika Universitas Paramadina (NIM 125103088) asal Tangerang Selatan sekaligus pemain basket aktif di UKM SHARKS Paramadina. Menggabungkan disiplin kompetitif di lapangan basket dengan rekayasa aplikasi web modern yang cepat, presisi, dan kolaboratif.',
                'bio_lengkap' => [
                    'Halo! Saya Ziyan Akbar Ramadhan, mahasiswa Teknik Informatika Universitas Paramadina (NIM 125103088) yang berdomisili di Tangerang Selatan.',
                    'Di luar perkuliahan dan pengembangan aplikasi web modern, saya aktif sebagai pemain bola basket di organisasi SHARKS Universitas Paramadina. Pengalaman bertanding di lapangan melatih saya untuk menjaga ketenangan di bawah tekanan, membaca tempo permainan, dan membangun komunikasi tim yang solid.',
                    'Prinsip yang sama saya bawa ke dunia rekayasa perangkat lunak: fondasi kode yang disiplin, kolaborasi tim yang efektif, serta eksekusi solusi digital yang responsif dan berdampak.',
                ],
                'status_kerja' => 'Terbuka untuk kolaborasi proyek web, magang software development, dan sparing/turnamen basket kampus.',
                'domisili' => 'Tangerang Selatan, Banten, ID',
                'email' => 'ziyan.akbar@students.paramadina.ac.id',
                'github_url' => 'https://github.com/ziyanakbar',
                'linkedin_url' => 'https://linkedin.com/in/ziyan-akbar-ramadhan',
                'instagram_url' => 'https://instagram.com/ziyanakbar',
                'website_url' => 'https://ziyanakbar.my.id',
                'nomor_punggung' => '08',
                'posisi_basket' => 'Guard • SHARKS Paramadina',
                'badges' => [
                    '# SHARKS Paramadina',
                    '# Basketball Athlete',
                    '# Fullstack Web Dev',
                    '# NIM 125103088',
                ],
                'avatar' => 'avatar-ziyan.svg',
            ]
        );

        $projects = [
            [
                'id' => 1,
                'nama' => 'SHARKS Roster & Scrimmage Tracker',
                'singkatan' => 'SHK',
                'kategori' => 'Sports Web App',
                'meta' => 'SHARKS Paramadina • Placeholder',
                'deskripsi' => 'Platform web internal untuk pencatatan statistik latihan, jadwal scrimmage, daftar roster pemain, dan rekap skor kuarter tim basket SHARKS Universitas Paramadina.',
                'teknologi' => ['Laravel 13', 'Tailwind CSS', 'SQLite', 'Blade'],
                'peran' => 'Lead Developer',
                'status' => 'Aktif',
                'link_url' => 'https://github.com/ziyanakbar/sharks-tracker',
                'link_text' => 'Buka Repositori',
                'fitur_kunci' => [
                    'Manajemen daftar roster pemain, nomor punggung, dan posisi.',
                    'Pencatatan jadwal latihan rutin & hasil pertandingan persahabatan.',
                    'Ringkasan poin kuarter (Q1–Q4) dan catatan evaluasi tim.',
                ],
                'tahun' => '2026 - Sekarang',
                'is_featured' => true,
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'nama' => 'Tangsel Hoops Court Finder',
                'singkatan' => 'THC',
                'kategori' => 'Community Platform',
                'meta' => 'Tangerang Selatan • Placeholder',
                'deskripsi' => 'Direktori interaktif lapangan basket indoor & outdoor di area Tangerang Selatan lengkap dengan informasi jam operasional, jenis permukaan lapangan, dan jadwal main bareng.',
                'teknologi' => ['JavaScript', 'Tailwind CSS', 'REST API', 'Maps UI'],
                'peran' => 'Frontend Developer',
                'status' => 'Aktif',
                'link_url' => 'https://github.com/ziyanakbar/tangsel-hoops',
                'link_text' => 'Lihat Demo',
                'fitur_kunci' => [
                    'Filter lapangan berdasarkan area (BSD, Bintaro, Pamulang, Ciputat).',
                    'Informasi fasilitas, pencahayaan malam, dan biaya sewa lapangan.',
                    'Jadwal komunitas mabar mingguan di Tangerang Selatan.',
                ],
                'tahun' => '2026',
                'is_featured' => true,
                'urutan' => 2,
            ],
            [
                'id' => 3,
                'nama' => 'ShotChart & BoxScore Analyzer',
                'singkatan' => 'SBA',
                'kategori' => 'Sports Analytics',
                'meta' => 'Proyek Akademik • Placeholder',
                'deskripsi' => 'Aplikasi pencatat statistik pertandingan bola basket (Points, Assists, Rebounds, Field Goal %) untuk membantu evaluasi akurasi tembakan pemain tiap kuarter.',
                'teknologi' => ['PHP', 'PostgreSQL', 'Chart UI', 'HTML5'],
                'peran' => 'Fullstack Developer',
                'status' => 'Selesai',
                'link_url' => 'https://github.com/ziyanakbar/shotchart-analyzer',
                'link_text' => 'Buka Repositori',
                'fitur_kunci' => [
                    'Perhitungan otomatis FG%, 3PT%, FT%, dan rasio Assist-to-Turnover.',
                    'Ekspor ringkasan box score pertandingan dalam format tabel.',
                    'Visualisasi zona tembakan efektif per kuarter.',
                ],
                'tahun' => '2025',
                'is_featured' => true,
                'urutan' => 3,
            ],
            [
                'id' => 4,
                'nama' => 'Portofolio Digital Ziyan Akbar',
                'singkatan' => 'ZAR',
                'kategori' => 'Personal Website',
                'meta' => 'Pemrograman Web • 2026',
                'deskripsi' => 'Website portofolio personal bertema Arena Hardwood & Scoreboard untuk menampilkan profil akademik, kiprah di SHARKS Paramadina, serta formulir kontak terintegrasi database.',
                'teknologi' => ['Laravel 13', 'Vite', 'Tailwind v4', 'SQLite'],
                'peran' => 'Creator',
                'status' => 'Aktif',
                'link_url' => '',
                'link_text' => 'Sedang Dilihat',
                'fitur_kunci' => [
                    'Desain Court Vision & Arena Scoreboard yang responsif.',
                    'Integrasi Eloquent ORM untuk profil, proyek, skill, dan kontak.',
                    'Validasi form server-side dengan proteksi CSRF Laravel.',
                ],
                'tahun' => '2026',
                'is_featured' => false,
                'urutan' => 4,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['id' => $project['id']], $project);
        }

        $educations = [
            [
                'id' => 1,
                'jurusan' => 'S1 Teknik Informatika (NIM: 125103088)',
                'instansi' => 'Universitas Paramadina',
                'periode' => '2025 - Sekarang',
                'deskripsi' => 'Fokus pengembangan aplikasi web modern, algoritma pemrograman, desain antarmuka, serta aktif berprestasi di UKM Basket SHARKS Paramadina.',
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'jurusan' => 'Jurusan IPA / MIPA (Placeholder)',
                'instansi' => 'SMA Negeri Placeholder Tangerang Selatan',
                'periode' => '2022 - 2025',
                'deskripsi' => 'Aktif di ekstrakurikuler bola basket sekolah, berpartisipasi dalam kompetisi liga pelajar tingkat Tangerang Selatan, dan mendalami dasar teknologi informasi.',
                'urutan' => 2,
            ],
        ];

        foreach ($educations as $education) {
            Education::query()->updateOrCreate(['id' => $education['id']], $education);
        }

        $skills = [
            [
                'id' => 1,
                'kategori' => 'spesialisasi',
                'judul' => 'Court Vision & Playmaking',
                'detail' => 'Ball-handling cepat, pembacaan tempo permainan (fast-break), akurasi passing, dan eksekusi perimeter shooting.',
                'level' => 92,
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'kategori' => 'spesialisasi',
                'judul' => 'Defense & Agility',
                'detail' => 'Man-to-man perimeter defense, transisi bertahan cepat, komunikasi rotasi tim, dan stamina kuarter penuh.',
                'level' => 88,
                'urutan' => 2,
            ],
            [
                'id' => 3,
                'kategori' => 'spesialisasi',
                'judul' => 'Web Development (Placeholder)',
                'detail' => 'Laravel, PHP, HTML5 Semantic, Tailwind CSS, JavaScript, dan pengelolaan RESTful routing.',
                'level' => 85,
                'urutan' => 3,
            ],
            [
                'id' => 4,
                'kategori' => 'spesialisasi',
                'judul' => 'UI/UX & Database (Placeholder)',
                'detail' => 'Desain layout responsif di Figma, struktur relasional SQLite / PostgreSQL, dan kontrol versi Git.',
                'level' => 82,
                'urutan' => 4,
            ],
            [
                'id' => 5,
                'kategori' => 'metodologi',
                'judul' => 'Q1 — Scouting & Perencanaan',
                'detail' => 'Menganalisis kebutuhan sistem maupun strategi lawan sebelum mengeksekusi rencana di lapangan.',
                'level' => 90,
                'urutan' => 1,
            ],
            [
                'id' => 6,
                'kategori' => 'metodologi',
                'judul' => 'Q2 — Eksekusi Fundamental',
                'detail' => 'Membangun fondasi kode yang bersih dan terstruktur selayaknya footwork serta teknik dasar basket yang disiplin.',
                'level' => 88,
                'urutan' => 2,
            ],
            [
                'id' => 7,
                'kategori' => 'metodologi',
                'judul' => 'Q3 — Komunikasi & Kolaborasi Tim',
                'detail' => 'Berkoordinasi erat seperti skema pick-and-roll bersama rekan tim di SHARKS Paramadina maupun tim developer.',
                'level' => 93,
                'urutan' => 3,
            ],
            [
                'id' => 8,
                'kategori' => 'metodologi',
                'judul' => 'Q4 — Evaluasi & Clutch Finish',
                'detail' => 'Melakukan pengujian menyeluruh, perbaikan bug di menit krusial, dan memastikan hasil akhir siap tampil maksimal.',
                'level' => 89,
                'urutan' => 4,
            ],
        ];

        foreach ($skills as $skill) {
            Skill::query()->updateOrCreate(['id' => $skill['id']], $skill);
        }

        $experiences = [
            [
                'id' => 1,
                'posisi' => 'Player & Roster Aktif Bola Basket',
                'instansi' => 'SHARKS Universitas Paramadina',
                'periode' => '2025 - Sekarang',
                'deskripsi' => 'Berlatih rutin, mewakili tim basket kampus dalam laga persahabatan & turnamen mahasiswa Jabodetabek, serta membangun chemistry dan strategi transisi cepat di lapangan.',
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'posisi' => 'Koordinator Strategi & Latihan Fisik (Placeholder)',
                'instansi' => 'Komunitas Basket Tangerang Selatan',
                'periode' => '2024 - Sekarang',
                'deskripsi' => 'Menginisiasi sesi latihan fundamental ball-handling, shooting drill, dan scrimmage mingguan antar pelajar/mahasiswa di Tangerang Selatan.',
                'urutan' => 2,
            ],
            [
                'id' => 3,
                'posisi' => 'Junior Web Developer (Placeholder)',
                'instansi' => 'Proyek Mandiri & Akademik Informatika',
                'periode' => '2025 - Sekarang',
                'deskripsi' => 'Merancang antarmuka responsif dan sistem informasi berbasis Laravel & Tailwind CSS untuk kebutuhan tugas kuliah dan organisasi kampus.',
                'urutan' => 3,
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::query()->updateOrCreate(['id' => $experience['id']], $experience);
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@ziyanakbar.my.id'],
            [
                'name' => 'Ziyan Akbar Ramadhan',
                'password' => Hash::make('password123'),
            ]
        );

        ContactMessage::query()->updateOrCreate(
            ['id' => 1],
            [
                'nama' => 'Dimas Pratama (UKM Basket)',
                'email' => 'dimas.basket@example.com',
                'telepon' => '+62 812-8899-1122',
                'kategori' => 'sparing',
                'layanan' => 'basket',
                'pesan' => 'Halo Ziyan, tim kami ingin mengajak sparing basket persahabatan melawan SHARKS Paramadina akhir pekan ini di Tangerang Selatan.',
                'is_read' => false,
            ]
        );

        ContactMessage::query()->updateOrCreate(
            ['id' => 2],
            [
                'nama' => 'Nadia Putri',
                'email' => 'nadia.putri@example.com',
                'telepon' => null,
                'kategori' => 'proyek',
                'layanan' => 'web',
                'pesan' => 'Hai Ziyan, saya tertarik berdiskusi tentang pembuatan website sistem informasi untuk acara kampus.',
                'is_read' => true,
            ]
        );
    }
}
