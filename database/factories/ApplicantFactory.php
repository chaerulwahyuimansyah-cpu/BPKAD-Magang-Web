<?php

namespace Database\Factories;

use App\Models\Applicant;
use App\Models\InternshipPeriod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Applicant>
 */
class ApplicantFactory extends Factory
{
    protected $model = Applicant::class;

    public function definition(): array
    {
        return [
            'registration_number' => 'BPKAD-TEST-'.fake()->unique()->numerify('#####'),
            'internship_period_id' => InternshipPeriod::factory(),
            'full_name' => fake()->name(),
            'identity_number' => fake()->unique()->numerify('20########'),
            'institution' => fake()->randomElement([
                'Universitas Diponegoro',
                'Politeknik Negeri Semarang',
                'Universitas Pancasakti Tegal',
                'SMK Negeri 1 Slawi',
                'Universitas Negeri Semarang',
            ]),
            'major' => fake()->randomElement([
                'Akuntansi',
                'Manajemen',
                'Teknik Informatika',
                'Sistem Informasi',
                'Administrasi Perkantoran',
            ]),
            'email' => fake()->unique()->safeEmail(),
            'whatsapp' => '08'.fake()->numerify('##########'),
            'address' => fake()->address(),
            'motivation' => fake()->paragraph(),
            'document_path' => null,
            'status' => Applicant::STATUS_MENUNGGU,
            'admin_note' => null,
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn () => [
            'status' => Applicant::STATUS_DITERIMA,
            'verified_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => Applicant::STATUS_DITOLAK,
            'verified_at' => now(),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => Applicant::STATUS_SELESAI,
            'verified_at' => now(),
        ]);
    }
}
