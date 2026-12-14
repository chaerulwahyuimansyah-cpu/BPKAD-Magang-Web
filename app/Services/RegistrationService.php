<?php

namespace App\Services;

use App\Models\Applicant;
use App\Models\InternshipPeriod;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    /**
     * Register a new applicant atomically.
     *
     * @throws ValidationException
     */
    public function register(array $data, ?UploadedFile $document = null): Applicant
    {
        $documentPath = null;

        try {
            return DB::transaction(function () use ($data, $document, &$documentPath) {
                /** @var InternshipPeriod|null $period */
                $period = InternshipPeriod::query()
                    ->whereKey($data['internship_period_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $period) {
                    throw ValidationException::withMessages([
                        'internship_period_id' => 'Periode magang tidak ditemukan.',
                    ]);
                }

                if (! $period->isRegistrationOpen()) {
                    throw ValidationException::withMessages([
                        'internship_period_id' => 'Pendaftaran pada periode ini sudah ditutup atau kuota sudah penuh.',
                    ]);
                }

                $duplicate = Applicant::query()
                    ->where('internship_period_id', $period->id)
                    ->where('email', $data['email'])
                    ->exists();

                if ($duplicate) {
                    throw ValidationException::withMessages([
                        'email' => 'Email ini sudah terdaftar pada periode yang dipilih.',
                    ]);
                }

                if ($document) {
                    $documentPath = $document->store(
                        'documents/'.$period->id.'/'.now()->format('Y-m'),
                        'local',
                    );
                }

                $registrationNumber = app(RegistrationNumberGenerator::class)->next();

                $applicant = Applicant::create([
                    'registration_number' => $registrationNumber,
                    'internship_period_id' => $period->id,
                    'full_name' => $data['full_name'],
                    'identity_number' => $data['identity_number'],
                    'institution' => $data['institution'],
                    'major' => $data['major'],
                    'email' => $data['email'],
                    'whatsapp' => $data['whatsapp'],
                    'address' => $data['address'],
                    'motivation' => $data['motivation'],
                    'document_path' => $documentPath,
                    'status' => Applicant::STATUS_MENUNGGU,
                ]);

                $applicant->setRelation('period', $period);

                return $applicant;
            });
        } catch (\Throwable $e) {
            if ($documentPath) {
                Storage::disk('local')->delete($documentPath);
            }

            throw $e;
        }
    }

}
