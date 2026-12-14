<?php

namespace Database\Factories;

use App\Models\InternshipPeriod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InternshipPeriod>
 */
class InternshipPeriodFactory extends Factory
{
    protected $model = InternshipPeriod::class;

    public function definition(): array
    {
        return [
            'name' => 'Periode Magang '.fake()->monthName(),
            'description' => 'Program magang di BPKAD Kabupaten Tegal.',
            'start_date' => now()->addMonth()->startOfMonth(),
            'end_date' => now()->addMonths(2)->endOfMonth(),
            'registration_start' => now()->subDays(7),
            'registration_end' => now()->addDays(21),
            'quota' => 10,
            'is_active' => true,
        ];
    }

    public function closed(): static
    {
        return $this->state(fn () => [
            'registration_start' => now()->subMonths(2),
            'registration_end' => now()->subDay(),
        ]);
    }

    public function open(): static
    {
        return $this->state(fn () => [
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addMonth(),
            'is_active' => true,
        ]);
    }
}
