<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    protected $table = 'tbl_data_pribadi';

    protected $fillable = [
        'nim',
        'nama',
        'tagline',
        'bio_ringkas',
        'bio_lengkap',
        'status_kerja',
        'domisili',
        'email',
        'github_url',
        'linkedin_url',
        'instagram_url',
        'website_url',
        'nomor_punggung',
        'posisi_basket',
        'badges',
        'avatar',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bio_lengkap' => 'array',
            'badges' => 'array',
        ];
    }

    /**
     * Retrieve the primary profile record or a sensible default instance.
     */
    public static function current(): self
    {
        return self::query()->first() ?? new self([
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
        ]);
    }
}
