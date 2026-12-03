<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminControlPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.profile.edit'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.projects.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.messages.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@ziyanakbar.my.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@ziyanakbar.my.id',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->get(route('admin.dashboard'))
            ->assertSuccessful()
            ->assertSee('Scoreboard Overview');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_can_update_profile_and_see_changes_on_home_page(): void
    {
        $this->seed(PortfolioSeeder::class);
        $user = User::query()->firstOrFail();

        $response = $this->actingAs($user)->put(route('admin.profile.update'), [
            'nim' => '125103088',
            'nama' => 'Ziyan Akbar Ramadhan',
            'tagline' => 'Point Guard SHARKS & Laravel Developer',
            'domisili' => 'Tangerang Selatan, Banten, ID',
            'nomor_punggung' => '08',
            'posisi_basket' => 'Point Guard • SHARKS Paramadina',
            'status_kerja' => 'Siap kolaborasi.',
            'email' => 'ziyan.akbar@students.paramadina.ac.id',
            'bio_ringkas' => 'Bio ringkas terbaru.',
            'bio_lengkap_text' => "Paragraf pertama.\nParagraf kedua.",
            'badges_text' => '# SHARKS Paramadina, # Laravel 13',
            'avatar' => 'avatar-ziyan.svg',
        ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $this->assertDatabaseHas('tbl_data_pribadi', [
            'nama' => 'Ziyan Akbar Ramadhan',
            'tagline' => 'Point Guard SHARKS & Laravel Developer',
        ]);

        $this->get(route('home'))
            ->assertSuccessful()
            ->assertSee('Point Guard SHARKS &amp; Laravel Developer', false);
    }

    public function test_admin_can_crud_projects(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('admin.projects.store'), [
            'nama' => 'SHARKS Playbook App',
            'singkatan' => 'SPA',
            'kategori' => 'Sports Tech',
            'status' => 'Aktif',
            'urutan' => 1,
            'is_featured' => '1',
            'teknologi_text' => 'Laravel 13, Tailwind CSS',
            'fitur_kunci_text' => "Diagram taktik\nStatistik pemain",
        ])->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->firstOrFail();
        $this->assertSame(['Laravel 13', 'Tailwind CSS'], $project->teknologi);
        $this->assertSame(['Diagram taktik', 'Statistik pemain'], $project->fitur_kunci);

        $this->actingAs($user)->put(route('admin.projects.update', $project), [
            'nama' => 'SHARKS Playbook v2',
            'singkatan' => 'SP2',
            'kategori' => 'Sports Tech',
            'status' => 'Selesai',
            'urutan' => 2,
            'teknologi_text' => 'Laravel 13, SQLite',
            'fitur_kunci_text' => 'Fitur baru',
        ])->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('tbl_portofolio', [
            'id' => $project->id,
            'nama' => 'SHARKS Playbook v2',
            'is_featured' => false,
        ]);

        $this->actingAs($user)->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseCount('tbl_portofolio', 0);
    }

    public function test_admin_can_crud_skills_educations_and_experiences(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('admin.skills.store'), [
            'kategori' => 'spesialisasi',
            'judul' => 'Three Point Shooting',
            'detail' => 'Akurasi tembakan tiga angka.',
            'level' => 91,
            'urutan' => 1,
        ])->assertRedirect(route('admin.skills.index'));

        $skill = Skill::query()->firstOrFail();
        $this->actingAs($user)->delete(route('admin.skills.destroy', $skill))
            ->assertRedirect(route('admin.skills.index'));
        $this->assertDatabaseCount('tbl_skill', 0);

        $this->actingAs($user)->post(route('admin.educations.store'), [
            'jurusan' => 'S1 Teknik Informatika',
            'instansi' => 'Universitas Paramadina',
            'periode' => '2025 - Sekarang',
            'urutan' => 1,
        ])->assertRedirect(route('admin.educations.index'));

        $education = Education::query()->firstOrFail();
        $this->actingAs($user)->delete(route('admin.educations.destroy', $education))
            ->assertRedirect(route('admin.educations.index'));
        $this->assertDatabaseCount('tbl_pendidikan', 0);

        $this->actingAs($user)->post(route('admin.experiences.store'), [
            'posisi' => 'Guard',
            'instansi' => 'SHARKS Paramadina',
            'periode' => '2025 - Sekarang',
            'urutan' => 1,
        ])->assertRedirect(route('admin.experiences.index'));

        $experience = Experience::query()->firstOrFail();
        $this->actingAs($user)->delete(route('admin.experiences.destroy', $experience))
            ->assertRedirect(route('admin.experiences.index'));
        $this->assertDatabaseCount('tbl_pengalaman', 0);
    }

    public function test_admin_can_view_toggle_and_delete_contact_messages(): void
    {
        $user = User::factory()->create();
        $message = ContactMessage::factory()->create(['is_read' => false]);

        $this->actingAs($user)->get(route('admin.messages.show', $message))
            ->assertSuccessful()
            ->assertSee($message->nama);

        $this->assertTrue($message->fresh()->is_read);

        $this->actingAs($user)->patch(route('admin.messages.toggle-read', $message))
            ->assertRedirect();

        $this->assertFalse($message->fresh()->is_read);

        $this->actingAs($user)->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'));

        $this->assertDatabaseCount('tbl_kontak', 0);
    }
}
