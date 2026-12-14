<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Applicant;
use App\Models\InternshipPeriod;
use App\Models\WebsiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    private InternshipPeriod $period;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        $this->admin = Admin::factory()->create();
        $this->period = InternshipPeriod::factory()->open()->create(['quota' => 2]);
    }

    public function test_reject_requires_reason_and_records_status_change(): void
    {
        $applicant = Applicant::factory()->create(['internship_period_id' => $this->period->id]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.reject', $applicant))
            ->assertSessionHasErrors('reason');
        $this->assertSame(Applicant::STATUS_MENUNGGU, $applicant->fresh()->status);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.reject', $applicant), ['reason' => 'Dokumen tidak lengkap.'])
            ->assertSessionHasNoErrors();

        $applicant->refresh();
        $this->assertSame(Applicant::STATUS_DITOLAK, $applicant->status);
        $this->assertSame('Dokumen tidak lengkap.', $applicant->rejection_reason);
        $this->assertSame($this->admin->id, $applicant->status_changed_by);
        $this->assertNotNull($applicant->status_changed_at);
    }

    public function test_request_revision_requires_note_and_records_status_change(): void
    {
        $applicant = Applicant::factory()->create(['internship_period_id' => $this->period->id]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.request-revision', $applicant))
            ->assertSessionHasErrors('revision_note');
        $this->assertSame(Applicant::STATUS_MENUNGGU, $applicant->fresh()->status);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.request-revision', $applicant), ['revision_note' => 'Surat pengantar belum ditandatangani.'])
            ->assertSessionHasNoErrors();

        $applicant->refresh();
        $this->assertSame(Applicant::STATUS_PERLU_PERBAIKAN, $applicant->status);
        $this->assertSame('Surat pengantar belum ditandatangani.', $applicant->revision_note);
        $this->assertSame($this->admin->id, $applicant->status_changed_by);
    }

    public function test_revision_applicant_can_be_accepted_and_quota_decreases(): void
    {
        $applicant = Applicant::factory()->create([
            'internship_period_id' => $this->period->id,
            'status' => Applicant::STATUS_PERLU_PERBAIKAN,
            'revision_note' => 'Perbaiki berkas.',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.accept', $applicant))
            ->assertSessionHasNoErrors();

        $applicant->refresh();
        $this->assertSame(Applicant::STATUS_DITERIMA, $applicant->status);
        $this->assertNull($applicant->revision_note);
        $this->assertSame(1, $this->period->fresh()->availableQuota());
    }

    public function test_revision_is_rejected_for_accepted_applicant(): void
    {
        $applicant = Applicant::factory()->accepted()->create(['internship_period_id' => $this->period->id]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.applicants.request-revision', $applicant), ['revision_note' => 'Perbaiki.'])
            ->assertSessionHasErrors('status');

        $this->assertSame(Applicant::STATUS_DITERIMA, $applicant->fresh()->status);
    }

    public function test_selection_page_lists_only_pending_and_revision_applicants(): void
    {
        Applicant::factory()->create(['internship_period_id' => $this->period->id, 'full_name' => 'Peserta Menunggu']);
        Applicant::factory()->create([
            'internship_period_id' => $this->period->id,
            'full_name' => 'Peserta Revisi',
            'status' => Applicant::STATUS_PERLU_PERBAIKAN,
        ]);
        Applicant::factory()->accepted()->create(['internship_period_id' => $this->period->id, 'full_name' => 'Peserta Diterima Sudah']);

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.selection.index'))
            ->assertOk()
            ->assertSee('Peserta Menunggu')
            ->assertSee('Peserta Revisi')
            ->assertDontSee('Peserta Diterima Sudah');
    }

    public function test_documents_page_and_preview_require_auth(): void
    {
        Storage::disk('local')->put('documents/test/surat.pdf', '%PDF-1.4 contoh');
        $applicant = Applicant::factory()->create([
            'internship_period_id' => $this->period->id,
            'document_path' => 'documents/test/surat.pdf',
        ]);

        $this->get(route('admin.documents.preview', $applicant))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.documents.index'))
            ->assertOk()
            ->assertSee('surat.pdf');

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.documents.preview', $applicant))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'inline; filename="Surat-Pengantar-'.$applicant->registration_number.'.pdf"');
    }

    public function test_public_status_check_requires_matching_identity(): void
    {
        $applicant = Applicant::factory()->create([
            'internship_period_id' => $this->period->id,
            'registration_number' => 'BPKAD-2026-9999',
            'identity_number' => '99887766',
            'status' => Applicant::STATUS_DITOLAK,
            'rejection_reason' => 'Surat pengantar kedaluwarsa.',
        ]);

        $this->get(route('registration.check'))->assertOk();

        $this->post(route('registration.check.store'), [
            'registration_number' => 'BPKAD-2026-9999',
            'identity_number' => 'salah',
        ])->assertSessionHasErrors('registration_number');

        $this->post(route('registration.check.store'), [
            'registration_number' => 'BPKAD-2026-9999',
            'identity_number' => '99887766',
        ])
            ->assertOk()
            ->assertSee('Alasan Penolakan')
            ->assertSee('Surat pengantar kedaluwarsa.');
    }

    public function test_media_upload_and_referenced_delete_guard(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.media.store'), ['image' => UploadedFile::fake()->image('galeri.jpg')])
            ->assertSessionHasNoErrors();

        $files = Storage::disk('public')->files('gallery');
        $this->assertNotEmpty($files);
        $filename = basename($files[0]);

        WebsiteContent::set('hero_image', $files[0], 'image');

        $this->actingAs($this->admin, 'admin')
            ->delete(route('admin.media.destroy', $filename))
            ->assertSessionHas('error');
        Storage::disk('public')->assertExists($files[0]);

        WebsiteContent::set('hero_image', 'website/hero-lain.jpg', 'image');

        $this->actingAs($this->admin, 'admin')
            ->delete(route('admin.media.destroy', $filename))
            ->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($files[0]);
    }

    public function test_applicant_index_date_filter_and_sort(): void
    {
        $zebra = Applicant::factory()->create([
            'internship_period_id' => $this->period->id,
            'full_name' => 'Zebra Peserta',
        ]);
        $zebra->forceFill(['created_at' => now()->subDays(10)])->save();

        $alpha = Applicant::factory()->create([
            'internship_period_id' => $this->period->id,
            'full_name' => 'Alpha Peserta',
        ]);
        $alpha->forceFill(['created_at' => now()->subDay()])->save();

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.applicants.index', [
                'date_from' => now()->subDays(2)->toDateString(),
                'date_to' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Alpha Peserta')
            ->assertSee('Total 1 pendaftar');

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.applicants.index', ['sort' => 'name']))
            ->assertOk()
            ->assertSeeInOrder(['Alpha Peserta', 'Zebra Peserta']);
    }

    public function test_account_password_change_requires_current_password(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.settings.account'), [
                'name' => $this->admin->name,
                'email' => $this->admin->email,
                'current_password' => 'salah-password',
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.settings.account'), [
                'name' => $this->admin->name,
                'email' => $this->admin->email,
                'current_password' => 'password',
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('password-baru-123', $this->admin->fresh()->password));
    }

    public function test_reports_filter_by_institution_and_show_recap(): void
    {
        Applicant::factory()->accepted()->create([
            'internship_period_id' => $this->period->id,
            'full_name' => 'Mahasiswa Universitas',
            'institution' => 'Universitas Contoh A',
        ]);
        Applicant::factory()->create([
            'internship_period_id' => $this->period->id,
            'full_name' => 'Siswa Sekolah',
            'institution' => 'Sekolah Contoh B',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.reports.index', ['institution' => 'Universitas Contoh']))
            ->assertOk()
            ->assertSee('Mahasiswa Universitas')
            ->assertSee('Universitas Contoh A')
            ->assertDontSee('Sekolah Contoh B');
    }
}
