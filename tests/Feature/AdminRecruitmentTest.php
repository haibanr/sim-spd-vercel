<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRecruitmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_publish_and_delete_announcements(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [
                'title' => 'Jadwal wawancara',
                'body' => 'Wawancara dilaksanakan pekan depan.',
                'audience' => 'all',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::query()->where('slug', 'jadwal-wawancara')->firstOrFail();
        $this->assertTrue($announcement->is_published);
        $this->assertSame($admin->id, $announcement->created_by);

        $this->patch(route('admin.announcements.publish', $announcement))
            ->assertRedirect(route('admin.announcements.index'));
        $this->assertFalse($announcement->fresh()->is_published);

        $this->put(route('admin.announcements.update', $announcement), [
            'title' => 'Jadwal wawancara terbaru',
            'body' => 'Informasi wawancara terbaru.',
            'audience' => 'applicants',
            'is_published' => '1',
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'slug' => 'jadwal-wawancara-terbaru',
            'audience' => 'applicants',
            'is_published' => true,
        ]);

        $this->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_admin_decision_updates_registration_and_member_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $applicant = User::factory()->create(['role' => 'applicant']);
        $registration = $this->createRegistration($applicant);

        $this->actingAs($admin)
            ->patch(route('admin.applicants.update', $registration), [
                'status' => 'accepted',
                'stage_note' => 'Selamat bergabung dengan SPD.',
            ])
            ->assertRedirect(route('admin.applicants.show', $registration));

        $registration->refresh();
        $applicant->refresh();
        $this->assertSame('accepted', $registration->status);
        $this->assertSame('member', $applicant->role);
        $this->assertSame($admin->id, $registration->reviewed_by);
        $this->assertNotNull($registration->reviewed_at);

        $this->patch(route('admin.applicants.update', $registration), [
            'status' => 'rejected',
            'stage_note' => 'Terima kasih sudah mendaftar.',
        ])->assertRedirect(route('admin.applicants.show', $registration));

        $this->assertSame('applicant', $applicant->fresh()->role);
    }

    public function test_admin_can_open_applicant_details_without_cv_controls(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $applicant = User::factory()->create(['role' => 'applicant']);
        $registration = $this->createRegistration($applicant);

        $detailUrl = route('admin.applicants.show', $registration);

        $this->actingAs($admin)
            ->get(route('admin.applicants.index'))
            ->assertOk()
            ->assertSee($detailUrl, false);

        $this->get($detailUrl)
            ->assertOk()
            ->assertSee('Motivasi pendaftaran')
            ->assertSee('Saya ingin berkontribusi dan belajar bersama.')
            ->assertDontSee('CV / portofolio')
            ->assertDontSee('Unduh file terlampir');

        $this->get("/admin/applicants/{$registration->id}/cv")->assertNotFound();
        $this->actingAs($applicant)
            ->get('/applicant/registration/cv')
            ->assertNotFound();
    }

    public function test_applicant_dashboard_only_shows_announcements_for_its_audience(): void
    {
        $applicant = User::factory()->create(['role' => 'applicant']);
        Announcement::query()->create([
            'title' => 'Info publik',
            'slug' => 'info-publik',
            'body' => 'Semua dapat membaca.',
            'audience' => 'all',
            'is_published' => true,
            'published_at' => now(),
        ]);
        Announcement::query()->create([
            'title' => 'Info pendaftar',
            'slug' => 'info-pendaftar',
            'body' => 'Khusus calon anggota.',
            'audience' => 'applicants',
            'is_published' => true,
            'published_at' => now(),
        ]);
        Announcement::query()->create([
            'title' => 'Info anggota diterima',
            'slug' => 'info-anggota-diterima',
            'body' => 'Khusus anggota diterima.',
            'audience' => 'accepted_only',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->actingAs($applicant)
            ->get(route('applicant.dashboard'))
            ->assertOk()
            ->assertSee('Info publik')
            ->assertSee('Info pendaftar')
            ->assertDontSee('Info anggota diterima');
    }

    private function createRegistration(User $user): Registration
    {
        return Registration::query()->create([
            'user_id' => $user->id,
            'name' => $user->name,
            'full_name' => $user->name,
            'student_id' => 'SPD-TEST-'.$user->id,
            'nim_or_id' => 'SPD-TEST-'.$user->id,
            'email' => $user->email,
            'division_first' => 'DIKPER',
            'division_second' => 'AOPP',
            'motivation' => 'Saya ingin berkontribusi dan belajar bersama.',
            'notes' => 'Saya ingin berkontribusi dan belajar bersama.',
            'status' => 'pending',
        ]);
    }
}
