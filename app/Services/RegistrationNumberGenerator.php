<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RegistrationNumberGenerator
{
    /**
     * Generate a sequential registration number for the current year.
     * Must be called inside a database transaction for locking to be effective.
     */
    public function next(): string
    {
        $year = (int) now()->format('Y');

        DB::table('registration_sequences')->insertOrIgnore([
            'year' => $year,
            'last_number' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $sequence = DB::table('registration_sequences')
            ->where('year', $year)
            ->lockForUpdate()
            ->first();

        $next = ((int) $sequence->last_number) + 1;

        DB::table('registration_sequences')
            ->where('year', $year)
            ->update(['last_number' => $next, 'updated_at' => now()]);

        return sprintf('BPKAD-%d-%04d', $year, $next);
    }
}
