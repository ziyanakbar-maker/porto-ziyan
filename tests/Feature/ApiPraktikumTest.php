<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Skill;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ApiPraktikumTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_weather_banner(): void
    {
        $this->seed(PortfolioSeeder::class);

        Http::fake([
            'https://api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 31.4,
                    'wind_speed_10m' => 11.2,
                ],
            ], 200),
        ]);

        $response = $this->get(route('home'));
        $response->assertSuccessful();
        $response->assertSee('Cuaca Jakarta saat ini:');
        $response->assertSee('31.4');
    }

    public function test_home_handles_weather_api_failure_gracefully(): void
    {
        $this->seed(PortfolioSeeder::class);

        Http::fake([
            'https://api.open-meteo.com/*' => Http::response([], 500),
        ]);

        $fallbackResponse = $this->get(route('home'));
        $fallbackResponse->assertSuccessful();
        $fallbackResponse->assertSee('Data cuaca sementara tidak tersedia');
    }

    public function test_pesan_page_loads_provinces_and_kota_endpoint_returns_regencies(): void
    {
        $this->seed(PortfolioSeeder::class);

        Http::fake([
            'https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json' => Http::response([
                ['id' => '31', 'name' => 'DKI JAKARTA'],
                ['id' => '36', 'name' => 'BANTEN'],
            ], 200),
            'https://emsifa.github.io/api-wilayah-indonesia/api/regencies/36.json' => Http::response([
                ['id' => '3674', 'province_id' => '36', 'name' => 'KOTA TANGERANG SELATAN'],
            ], 200),
        ]);

        $page = $this->get(route('pesan.create'));
        $page->assertSuccessful();
        $page->assertSee('Form Pesanan Souvenir');
        $page->assertSee('DKI JAKARTA');
        $page->assertSee('BANTEN');

        $kota = $this->getJson(route('pesan.kota', ['id' => '36']));
        $kota->assertSuccessful()
            ->assertJsonFragment(['id' => '3674', 'name' => 'KOTA TANGERANG SELATAN']);
    }

    public function test_projects_rest_api_crud_validation_and_search(): void
    {
        $this->seed(PortfolioSeeder::class);

        // 1. GET /api/projects -> 200
        $this->getJson('/api/projects')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'nama', 'kategori', 'status']]]);

        // 2. GET /api/projects/1 -> 200
        $first = Project::query()->firstOrFail();
        $this->getJson("/api/projects/{$first->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $first->id);

        // 3. GET /api/projects/9999 -> 404
        $this->getJson('/api/projects/9999')
            ->assertStatus(404);

        // 4. POST /api/projects valid -> 201
        $created = $this->postJson('/api/projects', [
            'nama' => 'Paramadina API Gateway',
            'kategori' => 'Backend Service',
            'deskripsi' => 'Layanan REST API untuk praktikum web.',
            'peran' => 'Backend Engineer',
            'status' => 'Aktif',
            'tahun' => '2026',
        ]);
        $created->assertStatus(201)
            ->assertJsonPath('data.nama', 'Paramadina API Gateway');
        $newId = $created->json('data.id');

        // 5. POST /api/projects invalid -> 422
        $this->postJson('/api/projects', [
            'nama' => '',
            'kategori' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['nama', 'kategori']);

        // 6. PUT /api/projects/{id} -> 200
        $this->putJson("/api/projects/{$newId}", [
            'status' => 'Produksi',
        ])->assertStatus(200)
            ->assertJsonPath('data.status', 'Produksi');

        // 7. Search ?search= -> 200
        $this->getJson('/api/projects?search=Paramadina')
            ->assertStatus(200)
            ->assertJsonFragment(['nama' => 'Paramadina API Gateway']);

        $this->getJson('/api/projects?search=kata_tidak_ditemukan_xyz')
            ->assertStatus(200)
            ->assertExactJson(['data' => []]);

        // 8. DELETE /api/projects/{id} -> 204
        $this->deleteJson("/api/projects/{$newId}")
            ->assertStatus(204);

        $this->assertDatabaseMissing('tbl_portofolio', ['id' => $newId]);
    }

    public function test_skills_rest_api_crud_and_search(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->getJson('/api/skills')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'kategori', 'judul', 'level']]]);

        $created = $this->postJson('/api/skills', [
            'kategori' => 'spesialisasi',
            'judul' => 'REST API Design',
            'detail' => 'Membangun API dengan Laravel Resource dan validasi JSON.',
            'level' => 90,
        ]);
        $created->assertStatus(201);
        $skillId = $created->json('data.id');

        $this->getJson('/api/skills?search=REST')
            ->assertStatus(200)
            ->assertJsonFragment(['judul' => 'REST API Design']);

        $this->putJson("/api/skills/{$skillId}", ['level' => 95])
            ->assertStatus(200)
            ->assertJsonPath('data.level', 95);

        $this->deleteJson("/api/skills/{$skillId}")
            ->assertStatus(204);

        $this->assertNull(Skill::find($skillId));
    }
}
