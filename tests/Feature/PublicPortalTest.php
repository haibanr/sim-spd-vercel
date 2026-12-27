<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Registration;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Disiplin dalam sikap.')
            ->assertSee('spd@stis.ac.id')
            ->assertSee('@spdstis · Instagram');
        $this->get('/struktur?periode=2026')
            ->assertOk()
            ->assertSee('Divisi SPD')
            ->assertSee('SPD (Satuan Penegak Disiplin)');
        $this->get('/proker')->assertOk()->assertSee('Proker & Berita');
        $this->get('/daftar')
            ->assertOk()
            ->assertSee('Formulir anggota baru')
            ->assertSee('name="password"', false)
            ->assertDontSee('name="portfolio"', false)
            ->assertDontSee('enctype="multipart/form-data"', false)
            ->assertSee('value="KOMANDO"', false);
    }

    public function test_production_public_urls_use_the_configured_application_url(): void
    {
        $this->app['env'] = 'production';
        config(['app.url' => 'https://sim-spd.example']);

        (new AppServiceProvider($this->app))->boot();

        $this->get('/')
            ->assertOk()
            ->assertSee('https://sim-spd.example/struktur', false)
            ->assertDontSee('http://:/');
    }

    public function test_structure_shows_asset_backed_divisions_without_board_or_period_controls(): void
    {
        Storage::fake('public');

        foreach ([
            'images/divisi_dikper.jpeg',
            'images/divisi_aopp.jpeg',
            'images/divisi_prok.jpeg',
            'images/divisi_aklh.jpeg',
            'images/divisi_dke.jpeg',
            'images/divisi_komando.jpeg',
        ] as $image) {
            Storage::disk('public')->put($image, 'test image');
        }

        $this->get('/struktur?periode=2026')
            ->assertOk()
            ->assertSee('Anggota divisi DIKPER')
            ->assertSee('Anggota divisi AOPP')
            ->assertSee('Anggota divisi PROK')
            ->assertSee('Anggota divisi AKLH')
            ->assertSee('Anggota divisi DKE')
            ->assertSee('Anggota divisi KOMANDO')
            ->assertDontSee('Badan Pengurus Harian')
            ->assertDontSee('Pilih periode kepengurusan')
            ->assertDontSee('2026 / 2027');
    }

    public function test_program_search_and_status_filters_are_applied(): void
    {
        $response = $this->get('/proker?status=upcoming&q=recruitment');

        $response->assertOk()
            ->assertSee('Open Recruitment')
            ->assertDontSee('DIKLAP');
    }

    public function test_program_detail_returns_not_found_for_unknown_slug(): void
    {
        $this->get('/proker/tidak-ada')->assertNotFound();
    }

    public function test_registration_creates_account_and_redirects_to_login(): void
    {
        Storage::fake('public');
        $this->seedDivisions();

        $response = $this->post('/daftar', [
            'name' => 'Nadia Putri',
            'student_id' => 'SPD-2026-001',
            'email' => 'NADIA@STIS.AC.ID',
            'password' => 'KataSandiAman123',
            'password_confirmation' => 'KataSandiAman123',
            'division_first' => 'DIKPER',
            'division_second' => 'AOPP',
            'portfolio' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            'motivation' => 'Saya ingin belajar bekerja sama dan memberi dampak positif.',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHas('success')
            ->assertSessionHas('_old_input.email', 'nadia@stis.ac.id');
        $this->assertGuest();
        $this->get(route('login'))->assertOk()->assertSee('Pendaftaran berhasil dikirim.');

        $registration = Registration::query()->where('student_id', 'SPD-2026-001')->firstOrFail();
        $this->assertSame('Nadia Putri', $registration->name);
        $this->assertSame('nadia@stis.ac.id', $registration->email);
        $this->assertSame('pending', $registration->status);
        $this->assertNotNull($registration->user_id);
        $this->assertNull($registration->portfolio_path);
        $this->assertNull($registration->cv_path);
        $this->assertSame([], Storage::disk('public')->allFiles('registrations'));

        $user = User::query()->where('email', 'nadia@stis.ac.id')->firstOrFail();
        $this->assertSame($user->id, $registration->user_id);
        $this->assertSame('applicant', $user->role);
        $this->assertTrue(Hash::check('KataSandiAman123', $user->password));
    }

    public function test_registration_rejects_duplicate_division_choices(): void
    {
        $this->seedDivisions();

        $response = $this->from('/daftar')->post('/daftar', [
            'name' => 'Nadia Putri',
            'student_id' => 'SPD-2026-002',
            'email' => 'nadia2@stis.ac.id',
            'password' => 'KataSandiAman123',
            'password_confirmation' => 'KataSandiAman123',
            'division_first' => 'DIKPER',
            'division_second' => 'DIKPER',
            'motivation' => 'Saya ingin belajar bekerja sama dan memberi dampak positif.',
        ]);

        $response->assertRedirect('/daftar')->assertSessionHasErrors('division_second');
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_registration_requires_a_valid_email_address(): void
    {
        $this->seedDivisions();

        $response = $this->from('/daftar')->post('/daftar', [
            'name' => 'Nadia Putri',
            'student_id' => 'SPD-2026-003',
            'email' => 'not-an-email',
            'password' => 'KataSandiAman123',
            'password_confirmation' => 'KataSandiAman123',
            'division_first' => 'DIKPER',
            'division_second' => 'AOPP',
            'motivation' => 'Saya ingin belajar bekerja sama dan memberi dampak positif.',
        ]);

        $response->assertRedirect('/daftar')->assertSessionHasErrors('email');
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $this->seedDivisions();

        $response = $this->from('/daftar')->post('/daftar', [
            'name' => 'Nadia Putri',
            'student_id' => 'SPD-2026-004',
            'email' => 'nadia4@stis.ac.id',
            'password' => 'KataSandiAman123',
            'password_confirmation' => 'Berbeda123',
            'division_first' => 'DIKPER',
            'division_second' => 'AOPP',
            'motivation' => 'Saya ingin belajar bekerja sama dan memberi dampak positif.',
        ]);

        $response->assertRedirect('/daftar')->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_registration_rejects_email_outside_stis_domain(): void
    {
        $this->seedDivisions();

        $this->from('/daftar')->post('/daftar', [
            'name' => 'Nadia Putri',
            'student_id' => 'SPD-2026-005',
            'email' => 'nadia@example.com',
            'password' => 'KataSandiAman123',
            'password_confirmation' => 'KataSandiAman123',
            'division_first' => 'DIKPER',
            'division_second' => 'AOPP',
            'motivation' => 'Saya ingin belajar bekerja sama dan memberi dampak positif.',
        ])
            ->assertRedirect('/daftar')
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('registrations', 0);
    }

    private function seedDivisions(): void
    {
        foreach (['DIKPER', 'AOPP', 'PROK', 'AKLH', 'DKE', 'KOMANDO'] as $name) {
            Division::query()->create([
                'name' => $name,
                'slug' => Str::slug($name),
                'is_active' => true,
            ]);
        }
    }
}
