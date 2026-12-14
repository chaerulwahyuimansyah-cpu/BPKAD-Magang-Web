<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Applicant;
use App\Models\InternshipPeriod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QuotaAndApplicantTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;
    private InternshipPeriod $period;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->admin = Admin::factory()->create();
        $this->period = InternshipPeriod::factory()->open()->create(['quota' => 2]);
    }

    public function test_admin_can_accept_pending_applicant_and_quota_decreases(): void
    {
        $applicant = Applicant::factory()->create(['internship_period_id' => $this->period->id]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.accept', $applicant), ['note' => 'Berkas lengkap'])
            ->assertSessionHasNoErrors();

        $applicant->refresh();
        $this->assertSame(Applicant::STATUS_DITERIMA, $applicant->status);
        $this->assertSame($this->admin->id, $applicant->verified_by);
        $this->assertSame(1, $this->period->fresh()->availableQuota());
    }

    public function test_admin_cannot_accept_beyond_quota(): void
    {
        Applicant::factory()->accepted()->count(2)->create(['internship_period_id' => $this->period->id]);
        $extra = Applicant::factory()->create(['internship_period_id' => $this->period->id]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.accept', $extra))
            ->assertSessionHasErrors('quota');

        $this->assertSame(Applicant::STATUS_MENUNGGU, $extra->fresh()->status);
    }

    public function test_rejecting_accepted_applicant_restores_quota(): void
    {
        $this->period->update(['quota' => 1]);
        $accepted = Applicant::factory()->accepted()->create(['internship_period_id' => $this->period->id]);
        $this->assertSame(0, $this->period->fresh()->availableQuota());

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.reject', $accepted), ['note' => 'Tidak lolos'])
            ->assertSessionHasNoErrors();

        $this->assertSame(Applicant::STATUS_DITOLAK, $accepted->fresh()->status);
        $this->assertSame(1, $this->period->fresh()->availableQuota());
    }

    public function test_completed_applicant_still_occupies_quota_and_cannot_be_rejected(): void
    {
        $completed = Applicant::factory()->completed()->create(['internship_period_id' => $this->period->id]);

        $this->assertSame(1, $this->period->fresh()->availableQuota());

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.reject', $completed))
            ->assertSessionHasErrors('status');

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.complete', $completed))
            ->assertSessionHasNoErrors();
    }

    public function test_admin_can_mark_accepted_applicant_as_completed(): void
    {
        $applicant = Applicant::factory()->accepted()->create(['internship_period_id' => $this->period->id]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.complete', $applicant))
            ->assertSessionHasNoErrors();

        $this->assertSame(Applicant::STATUS_SELESAI, $applicant->fresh()->status);
    }

    public function test_quota_cannot_be_lowered_below_occupied(): void
    {
        $this->period->update(['quota' => 1]);
        Applicant::factory()->accepted()->create(['internship_period_id' => $this->period->id]);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.periods.update', $this->period), [
                'name' => $this->period->name,
                'description' => 'x',
                'start_date' => $this->period->start_date->toDateString(),
                'end_date' => $this->period->end_date->toDateString(),
                'registration_start' => $this->period->registration_start->toDateString(),
                'registration_end' => $this->period->registration_end->toDateString(),
                'quota' => 0,
                'is_active' => 1,
            ])->assertSessionHasErrors('quota');

        $this->assertSame(1, $this->period->fresh()->quota);
    }

    public function test_admin_can_verify_document(): void
    {
        Storage::disk('local')->put('documents/test.pdf', "%PDF-1.4 fake");
        $applicant = Applicant::factory()->create([
            'internship_period_id' => $this->period->id,
            'document_path' => 'documents/test.pdf',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.verify-document', $applicant))
            ->assertSessionHasNoErrors();

        $applicant->refresh();
        $this->assertNotNull($applicant->document_verified_at);
        $this->assertTrue($applicant->isDocumentVerified());
    }

    public function test_document_download_requires_authentication(): void
    {
        Storage::disk('local')->put('documents/secret.pdf', "%PDF-secret");
        $applicant = Applicant::factory()->create([
            'internship_period_id' => $this->period->id,
            'document_path' => 'documents/secret.pdf',
        ]);

        $this->get(route('admin.applicants.document', $applicant))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.applicants.document', $applicant))
            ->assertOk();
    }

    public function test_admin_applicant_crud(): void
    {
        // Create (manual)
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.store'), [
                'internship_period_id' => $this->period->id,
                'full_name' => 'Manual User',
                'identity_number' => '999888',
                'institution' => 'Universitas Tegal',
                'major' => 'Akuntansi',
                'email' => 'manual@example.com',
                'whatsapp' => '081200001111',
                'address' => 'Tegal',
                'motivation' => 'Motivasi manual yang cukup panjang untuk kebutuhan validasi.',
                'document' => UploadedFile::fake()->createWithContent('surat.pdf', "%PDF-1.4\n%%EOF\n"),
            ])->assertRedirect();

        $applicant = Applicant::where('email', 'manual@example.com')->firstOrFail();
        $this->assertSame(Applicant::STATUS_MENUNGGU, $applicant->status);

        // Read pages
        $this->actingAs($this->admin, 'admin')->get(route('admin.applicants.index'))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.applicants.show', $applicant))->assertOk()->assertSee('Manual User');
        $this->actingAs($this->admin, 'admin')->get(route('admin.applicants.edit', $applicant))->assertOk();

        // Update
        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.applicants.update', $applicant), [
                'internship_period_id' => $this->period->id,
                'full_name' => 'Manual User Updated',
                'identity_number' => '999888',
                'institution' => 'Universitas Tegal',
                'major' => 'Akuntansi',
                'email' => 'manual@example.com',
                'whatsapp' => '081200001111',
                'address' => 'Tegal Baru',
                'motivation' => 'Motivasi manual yang cukup panjang untuk kebutuhan validasi.',
            ])->assertRedirect(route('admin.applicants.show', $applicant));
        $this->assertSame('Manual User Updated', $applicant->fresh()->full_name);

        // Delete
        $this->actingAs($this->admin, 'admin')
            ->delete(route('admin.applicants.destroy', $applicant))
            ->assertRedirect(route('admin.applicants.index'));
        $this->assertDatabaseMissing('applicants', ['id' => $applicant->id]);
    }

    public function test_period_crud_and_delete_guard(): void
    {
        $payload = [
            'name' => 'Periode Baru 2027',
            'description' => 'Tes',
            'start_date' => now()->addMonth()->toDateString(),
            'end_date' => now()->addMonths(2)->toDateString(),
            'registration_start' => now()->toDateString(),
            'registration_end' => now()->addMonth()->toDateString(),
            'quota' => 5,
            'is_active' => 1,
        ];

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.periods.store'), $payload)
            ->assertRedirect(route('admin.periods.index'));

        $new = InternshipPeriod::where('name', 'Periode Baru 2027')->firstOrFail();

        $payload['quota'] = 7;
        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.periods.update', $new), $payload)
            ->assertRedirect(route('admin.periods.index'));
        $this->assertSame(7, $new->fresh()->quota);

        // Delete empty period succeeds
        $this->actingAs($this->admin, 'admin')
            ->delete(route('admin.periods.destroy', $new))
            ->assertRedirect(route('admin.periods.index'));
        $this->assertDatabaseMissing('internship_periods', ['id' => $new->id]);

        // Delete period with applicants is blocked (warning flash, still exists)
        Applicant::factory()->create(['internship_period_id' => $this->period->id]);
        $this->actingAs($this->admin, 'admin')
            ->delete(route('admin.periods.destroy', $this->period));
        $this->assertDatabaseHas('internship_periods', ['id' => $this->period->id]);
    }

    public function test_admin_can_update_content_and_settings(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.contents.update'), [
                'site_title' => 'Judul Baru BPKAD',
                'hero_title' => 'Hero Baru',
                'hero_subtitle' => 'Subjudul',
                'hero_description' => 'Deskripsi hero baru.',
                'about_title' => 'Tentang Baru',
                'about_description' => 'Deskripsi profil baru.',
                'requirements' => "Satu\nDua",
                'registration_intro' => 'Intro pendaftaran baru.',
            ])->assertRedirect(route('admin.contents.index'));
        $this->assertDatabaseHas('website_contents', ['key' => 'site_title', 'value' => 'Judul Baru BPKAD']);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.settings.institution'), [
                'institution_name' => 'BPKAD Kabupaten Tegal',
                'institution_short' => 'BPKAD Tegal',
                'address' => 'Jl. Ahmad Yani Slawi',
                'phone' => '(0283) 12345',
                'email' => 'bpkad@tegalkab.go.id',
                'website' => 'https://tegalkab.go.id',
                'office_hours' => 'Senin-Jumat',
                'footer_text' => 'Footer baru',
            ])->assertRedirect(route('admin.settings.index'));
        $this->assertDatabaseHas('website_settings', ['key' => 'institution_short', 'value' => 'BPKAD Tegal']);
    }

    public function test_admin_can_upload_hero_image(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.contents.update'), [
                'site_title' => 'Judul BPKAD',
                'hero_title' => 'Hero',
                'hero_subtitle' => 'Sub',
                'hero_description' => 'Deskripsi hero.',
                'about_title' => 'Tentang',
                'about_description' => 'Profil.',
                'requirements' => 'Syarat',
                'registration_intro' => 'Intro.',
                'hero_image' => UploadedFile::fake()->image('gedung.jpg'),
            ])->assertRedirect(route('admin.contents.index'));

        $path = \App\Models\WebsiteContent::get('hero_image');
        $this->assertNotEmpty($path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_reports_export_excel_pdf_and_print(): void
    {
        Applicant::factory()->accepted()->create(['internship_period_id' => $this->period->id, 'full_name' => 'Peserta Diterima']);

        $excel = $this->actingAs($this->admin, 'admin')->get(route('admin.reports.excel'));
        $excel->assertOk();
        $this->assertStringContainsString('spreadsheetml', $excel->headers->get('Content-Type') ?? '');

        $pdf = $this->actingAs($this->admin, 'admin')->get(route('admin.reports.pdf'));
        $pdf->assertOk();
        $this->assertStringStartsWith('%PDF', $pdf->getContent());

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.reports.print'))
            ->assertOk()
            ->assertSee('Peserta Diterima');
    }
}
