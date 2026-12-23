<?php

namespace Tests\Feature;

use App\Models\AcademicEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_public_portal_pages_are_accessible_without_login(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('UNIBAN');
        $this->get('/kalender-akademik')->assertStatus(200)->assertSee('Kalender Akademik');
        $this->get('/berita')->assertStatus(200)->assertSee('Berita Kampus');
        $this->get('/pengumuman')->assertStatus(200)->assertSee('Pengumuman');
        $this->get('/program-studi')->assertStatus(200)->assertSee('Program Studi');
        $this->get('/fasilitas')->assertStatus(200)->assertSee('Fasilitas');
    }

    public function test_academic_calendar_semester_filter_works(): void
    {
        $response = $this->get('/kalender-akademik?semester=Ganjil');
        $response->assertStatus(200);
        $response->assertSee('Semester Ganjil');
        $response->assertDontSee('Pendaftaran Semester Antara / Pendek 2027');
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_editor_receives_403_when_accessing_admin_only_routes(): void
    {
        $editor = User::where('role', 'editor')->firstOrFail();

        $this->actingAs($editor)->get('/admin/users')->assertStatus(403);
        $this->actingAs($editor)->get('/admin/pengaturan')->assertStatus(403);
        $this->actingAs($editor)->get('/admin/program-studi')->assertStatus(403);
        $this->actingAs($editor)->get('/admin/fasilitas')->assertStatus(403);
    }

    public function test_editor_can_access_allowed_content_modules(): void
    {
        $editor = User::where('role', 'editor')->firstOrFail();

        $this->actingAs($editor)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($editor)->get('/admin/berita')->assertStatus(200);
        $this->actingAs($editor)->get('/admin/pengumuman')->assertStatus(200);
        $this->actingAs($editor)->get('/admin/kalender-akademik')->assertStatus(200);
    }

    public function test_admin_can_create_academic_event_with_validation(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        // Invalid end_date before start_date
        $this->actingAs($admin)->post('/admin/kalender-akademik', [
            'title' => 'Agenda Tidak Valid',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'category' => 'Ujian',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-10',
        ])->assertSessionHasErrors('end_date');

        // Valid creation
        $this->actingAs($admin)->post('/admin/kalender-akademik', [
            'title' => 'Seminar Proposal Skripsi',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'category' => 'Ujian',
            'start_date' => '2026-11-10',
            'end_date' => '2026-11-15',
            'is_published' => true,
        ])->assertRedirect('/admin/kalender-akademik');

        $this->assertDatabaseHas('academic_events', [
            'title' => 'Seminar Proposal Skripsi',
            'semester' => 'Ganjil',
        ]);
    }
}
