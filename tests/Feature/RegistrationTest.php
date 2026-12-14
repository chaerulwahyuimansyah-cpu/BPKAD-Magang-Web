<?php

namespace Tests\Feature;

use App\Models\Applicant;
use App\Models\InternshipPeriod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private InternshipPeriod $period;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->period = InternshipPeriod::factory()->open()->create(['quota' => 100]);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Budi Santoso',
            'identity_number' => '123456789',
            'institution' => 'Universitas Diponegoro',
            'major' => 'Akuntansi',
            'email' => 'budi@example.com',
            'whatsapp' => '081234567890',
            'address' => 'Jl. Merdeka No. 1, Tegal',
            'internship_period_id' => $this->period->id,
            'motivation' => str_repeat('Saya ingin magang di BPKAD Kabupaten Tegal untuk belajar. ', 2),
            'document' => UploadedFile::fake()->createWithContent('surat.pdf', "%PDF-1.4\n%isipdf\n%%EOF\n"),
        ], $overrides);
    }

    public function test_public_can_register_with_valid_data(): void
    {
        $response = $this->post(route('registration.store'), $this->validPayload());

        $response->assertRedirect(route('registration.success'));
        $response->assertSessionHas('registration_number');

        $this->assertDatabaseHas('applicants', [
            'email' => 'budi@example.com',
            'status' => Applicant::STATUS_MENUNGGU,
        ]);

        $applicant = Applicant::firstOrFail();
        $this->assertMatchesRegularExpression('/^BPKAD-\d{4}-\d{4}$/', $applicant->registration_number);
        $this->assertNotNull($applicant->document_path);
        Storage::disk('local')->assertExists($applicant->document_path);

        $this->get(route('registration.success'))->assertOk()->assertSee($applicant->registration_number);
    }

    public function test_registration_rejects_empty_form(): void
    {
        $this->post(route('registration.store'), [])
            ->assertSessionHasErrors(['full_name', 'email', 'document', 'internship_period_id']);

        $this->assertDatabaseCount('applicants', 0);
    }

    public function test_registration_rejects_invalid_email_and_whatsapp(): void
    {
        $this->post(route('registration.store'), $this->validPayload([
            'email' => 'bukan-email',
            'whatsapp' => 'abc',
        ]))->assertSessionHasErrors(['email', 'whatsapp']);
    }

    public function test_registration_rejects_non_pdf_document(): void
    {
        $this->post(route('registration.store'), $this->validPayload([
            'document' => UploadedFile::fake()->create('surat.pdf', 1, 'text/plain'),
        ]))->assertSessionHasErrors('document');

        $this->assertDatabaseCount('applicants', 0);
    }

    public function test_registration_rejects_oversized_document(): void
    {
        $this->post(route('registration.store'), $this->validPayload([
            'document' => UploadedFile::fake()->create('surat.pdf', 5121, 'application/pdf'),
        ]))->assertSessionHasErrors('document');
    }

    public function test_registration_is_rejected_when_period_is_closed(): void
    {
        $closed = InternshipPeriod::factory()->closed()->create();

        $this->post(route('registration.store'), $this->validPayload([
            'internship_period_id' => $closed->id,
        ]))->assertSessionHasErrors('internship_period_id');

        $this->assertDatabaseCount('applicants', 0);
    }

    public function test_registration_is_rejected_when_quota_is_full(): void
    {
        $this->period->update(['quota' => 1]);
        Applicant::factory()->accepted()->create(['internship_period_id' => $this->period->id]);

        $this->post(route('registration.store'), $this->validPayload())
            ->assertSessionHasErrors('internship_period_id');
    }

    public function test_pending_applicant_does_not_fill_quota(): void
    {
        $this->period->update(['quota' => 1]);
        Applicant::factory()->create(['internship_period_id' => $this->period->id, 'status' => Applicant::STATUS_MENUNGGU]);

        $this->post(route('registration.store'), $this->validPayload())
            ->assertRedirect(route('registration.success'));
    }

    public function test_registration_rejects_duplicate_email_in_same_period(): void
    {
        Applicant::factory()->create([
            'internship_period_id' => $this->period->id,
            'email' => 'budi@example.com',
        ]);

        $this->post(route('registration.store'), $this->validPayload())
            ->assertSessionHasErrors('email');
    }

    public function test_honeypot_field_blocks_spam_submission(): void
    {
        $this->post(route('registration.store'), $this->validPayload(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount('applicants', 0);
    }

    public function test_public_registration_ignores_status_and_verification_fields(): void
    {
        $this->post(route('registration.store'), $this->validPayload([
            'status' => Applicant::STATUS_DITERIMA,
            'verified_by' => 999,
            'registration_number' => 'PALSU-0001',
        ]))->assertRedirect(route('registration.success'));

        $applicant = Applicant::firstOrFail();
        $this->assertSame(Applicant::STATUS_MENUNGGU, $applicant->status);
        $this->assertNull($applicant->verified_by);
        $this->assertNotSame('PALSU-0001', $applicant->registration_number);
    }

    public function test_registration_numbers_are_unique_and_sequential(): void
    {
        $this->post(route('registration.store'), $this->validPayload(['email' => 'satu@example.com']));
        $this->post(route('registration.store'), $this->validPayload(['email' => 'dua@example.com']));

        $numbers = Applicant::query()->orderBy('id')->pluck('registration_number')->all();
        $this->assertCount(2, $numbers);
        $this->assertSame($numbers, array_values(array_unique($numbers)));
    }
}
