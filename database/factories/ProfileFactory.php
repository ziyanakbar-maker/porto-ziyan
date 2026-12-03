<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nim' => '125103088',
            'nama' => fake()->name(),
            'tagline' => 'Fullstack Web Developer • Student-Athlete (Basketball)',
            'bio_ringkas' => fake()->paragraph(),
            'bio_lengkap' => [fake()->paragraph(), fake()->paragraph()],
            'status_kerja' => 'Terbuka untuk peluang kolaborasi & sparing basket.',
            'domisili' => 'Tangerang Selatan, Banten, ID',
            'email' => fake()->safeEmail(),
            'github_url' => 'https://github.com/'.fake()->userName(),
            'linkedin_url' => 'https://linkedin.com/in/'.fake()->userName(),
            'instagram_url' => 'https://instagram.com/'.fake()->userName(),
            'website_url' => fake()->url(),
            'nomor_punggung' => '08',
            'posisi_basket' => 'Guard • SHARKS Paramadina',
            'badges' => ['# SHARKS Paramadina', '# Basketball Athlete'],
            'avatar' => 'avatar-ziyan.svg',
        ];
    }
}
