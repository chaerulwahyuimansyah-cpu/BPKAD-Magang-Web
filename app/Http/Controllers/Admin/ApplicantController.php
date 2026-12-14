<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Applicant;
use App\Models\InternshipPeriod;
use App\Services\QuotaService;
use App\Services\RegistrationNumberGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ApplicantController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'status' => $request->string('status')->toString(),
            'period' => $request->integer('period'),
            'date_from' => $request->string('date_from')->toString(),
            'date_to' => $request->string('date_to')->toString(),
            'sort' => $request->string('sort')->toString() ?: 'latest',
        ];

        $applicants = Applicant::query()
            ->with('period')
            ->search($filters['search'])
            ->status($filters['status'])
            ->period($filters['period'])
            ->when($filters['date_from'], fn ($query) => $query->whereDate('created_at', '>=', $filters['date_from']))
            ->when($filters['date_to'], fn ($query) => $query->whereDate('created_at', '<=', $filters['date_to']))
            ->when($filters['sort'] === 'name', fn ($query) => $query->orderBy('full_name'))
            ->when($filters['sort'] === 'name_desc', fn ($query) => $query->orderByDesc('full_name'))
            ->when($filters['sort'] === 'status', fn ($query) => $query->orderBy('status')->latest())
            ->when(! in_array($filters['sort'], ['name', 'name_desc', 'status'], true), fn ($query) => $query->latest())
            ->paginate(10)
            ->withQueryString();

        return view('admin.applicants.index', [
            'applicants' => $applicants,
            'filters' => $filters,
            'periods' => InternshipPeriod::query()->orderByDesc('registration_start')->get(),
            'statuses' => Applicant::STATUSES,
        ]);
    }

    public function create()
    {
        return view('admin.applicants.create', [
            'periods' => InternshipPeriod::query()->orderByDesc('registration_start')->get(),
        ]);
    }

    public function store(Request $request, RegistrationNumberGenerator $numbers)
    {
        $validated = $this->validateApplicant($request, null, true);
        $document = $request->file('document');
        unset($validated['document']);

        $applicant = DB::transaction(function () use ($document, $validated, $numbers) {
            $duplicate = Applicant::query()
                ->where('internship_period_id', $validated['internship_period_id'])
                ->where('email', $validated['email'])
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'email' => 'Email ini sudah terdaftar pada periode tersebut.',
                ]);
            }

            $documentPath = $document
                ? $document->store('documents/manual/'.now()->format('Y-m'), 'local')
                : null;

            $applicant = Applicant::create([
                ...$validated,
                'registration_number' => $numbers->next(),
                'document_path' => $documentPath,
                'status' => Applicant::STATUS_MENUNGGU,
            ]);

            ActivityLog::record(
                'applicant.created',
                'Menambahkan pendaftar manual '.$applicant->full_name.' ('.$applicant->registration_number.').',
                $applicant,
                Auth::guard('admin')->id(),
            );

            return $applicant;
        });

        return redirect()
            ->route('admin.applicants.show', $applicant)
            ->with('success', 'Pendaftar manual berhasil ditambahkan.');
    }

    public function show(Applicant $applicant)
    {
        $applicant->load(['period', 'verifier', 'documentVerifier', 'statusChanger']);

        $activities = ActivityLog::query()
            ->where('subject_type', Applicant::class)
            ->where('subject_id', $applicant->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.applicants.show', [
            'applicant' => $applicant,
            'activities' => $activities,
        ]);
    }

    public function edit(Applicant $applicant)
    {
        return view('admin.applicants.edit', [
            'applicant' => $applicant,
            'periods' => InternshipPeriod::query()->orderByDesc('registration_start')->get(),
        ]);
    }

    public function update(Request $request, Applicant $applicant)
    {
        $validated = $this->validateApplicant($request, $applicant, false);

        $duplicate = Applicant::query()
            ->where('internship_period_id', $validated['internship_period_id'])
            ->where('email', $validated['email'])
            ->whereKeyNot($applicant->getKey())
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'email' => 'Email ini sudah terdaftar pada periode tersebut.',
            ]);
        }

        if ($request->hasFile('document')) {
            $newPath = $request->file('document')->store('documents/manual/'.now()->format('Y-m'), 'local');

            if ($applicant->document_path) {
                Storage::disk('local')->delete($applicant->document_path);
            }

            $validated['document_path'] = $newPath;
            $validated['document_verified_at'] = null;
            $validated['document_verified_by'] = null;
        }

        unset($validated['document']);
        $applicant->update($validated);

        ActivityLog::record(
            'applicant.updated',
            'Memperbarui data pendaftar '.$applicant->full_name.' ('.$applicant->registration_number.').',
            $applicant,
            Auth::guard('admin')->id(),
        );

        return redirect()
            ->route('admin.applicants.show', $applicant)
            ->with('success', 'Data pendaftar berhasil diperbarui.');
    }

    public function destroy(Applicant $applicant)
    {
        if ($applicant->document_path) {
            Storage::disk('local')->delete($applicant->document_path);
        }

        $name = $applicant->full_name;
        $number = $applicant->registration_number;

        $applicant->delete();

        ActivityLog::record(
            'applicant.deleted',
            'Menghapus pendaftar '.$name.' ('.$number.').',
            null,
            Auth::guard('admin')->id(),
        );

        return redirect()
            ->route('admin.applicants.index')
            ->with('success', 'Pendaftar berhasil dihapus.');
    }

    public function downloadDocument(Applicant $applicant)
    {
        if (! $applicant->document_path || ! Storage::disk('local')->exists($applicant->document_path)) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $applicant->document_path,
            'Surat-Pengantar-'.$applicant->registration_number.'.pdf',
        );
    }

    public function verifyDocument(Applicant $applicant, QuotaService $quota)
    {
        if (! $applicant->document_path) {
            throw ValidationException::withMessages([
                'document' => 'Pendaftar ini belum memiliki dokumen surat pengantar.',
            ]);
        }

        $quota->verifyDocument($applicant, Auth::guard('admin')->user());

        return back()->with('success', 'Dokumen pendaftar berhasil diverifikasi.');
    }

    public function accept(Request $request, Applicant $applicant, QuotaService $quota)
    {
        $note = $request->validate(['note' => ['nullable', 'string', 'max:1000']])['note'] ?? null;

        $quota->accept($applicant, Auth::guard('admin')->user(), $note);

        return back()->with('success', 'Pendaftar '.$applicant->full_name.' berhasil diterima.');
    }

    public function reject(Request $request, Applicant $applicant, QuotaService $quota)
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $quota->reject($applicant, Auth::guard('admin')->user(), $validated['reason'] ?? $validated['note'] ?? null);

        return back()->with('success', 'Pendaftar '.$applicant->full_name.' berhasil ditolak.');
    }

    public function requestRevision(Request $request, Applicant $applicant, QuotaService $quota)
    {
        $validated = $request->validate([
            'revision_note' => ['nullable', 'string', 'max:1000'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $quota->requestRevision($applicant, Auth::guard('admin')->user(), $validated['revision_note'] ?? $validated['note'] ?? null);

        return back()->with('success', 'Perbaikan dokumen diminta dari '.$applicant->full_name.'.');
    }

    public function complete(Request $request, Applicant $applicant, QuotaService $quota)
    {
        $note = $request->validate(['note' => ['nullable', 'string', 'max:1000']])['note'] ?? null;

        $quota->complete($applicant, Auth::guard('admin')->user(), $note);

        return back()->with('success', 'Peserta '.$applicant->full_name.' ditandai selesai.');
    }

    protected function validateApplicant(Request $request, ?Applicant $applicant, bool $isCreate): array
    {
        return $request->validate([
            'internship_period_id' => ['required', 'integer', 'exists:internship_periods,id'],
            'full_name' => ['required', 'string', 'max:150'],
            'identity_number' => ['required', 'string', 'max:50'],
            'institution' => ['required', 'string', 'max:150'],
            'major' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'whatsapp' => ['required', 'string', 'regex:/^(\+62|62|0)[0-9]{8,13}$/'],
            'address' => ['required', 'string', 'max:500'],
            'motivation' => ['required', 'string', 'min:10', 'max:2000'],
            'document' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:5120'],
        ], [
            'whatsapp.regex' => 'Nomor WhatsApp tidak valid.',
            'document.mimes' => 'Dokumen harus berupa file PDF.',
            'document.mimetypes' => 'Dokumen harus berupa file PDF yang valid.',
        ]);
    }
}
