<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\InternshipPeriod;
use App\Models\WebsiteContent;
use App\Models\WebsiteSetting;
use App\Services\RegistrationService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function create()
    {
        $periods = InternshipPeriod::query()
            ->withQuotaStats()
            ->where('is_active', true)
            ->orderBy('registration_start')
            ->get();

        return view('public.registration', [
            'contents' => WebsiteContent::map(),
            'settings' => WebsiteSetting::map(),
            'periods' => $periods,
        ]);
    }

    public function store(Request $request, RegistrationService $service)
    {
        if ($request->filled('website')) {
            throw ValidationException::withMessages([
                'website' => 'Pengiriman formulir terdeteksi sebagai spam.',
            ]);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'identity_number' => ['required', 'string', 'max:50'],
            'institution' => ['required', 'string', 'max:150'],
            'major' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'whatsapp' => ['required', 'string', 'regex:/^(\+62|62|0)[0-9]{8,13}$/'],
            'address' => ['required', 'string', 'max:500'],
            'internship_period_id' => ['required', 'integer', 'exists:internship_periods,id'],
            'motivation' => ['required', 'string', 'min:30', 'max:2000'],
            'document' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:5120'],
        ], [
            'whatsapp.regex' => 'Nomor WhatsApp tidak valid. Gunakan format 08xxxxxxxxxx atau +62xxxxxxxxxx.',
            'document.mimes' => 'Surat pengantar harus berupa file PDF.',
            'document.mimetypes' => 'Surat pengantar harus berupa file PDF yang valid.',
            'document.max' => 'Ukuran surat pengantar maksimal 5 MB.',
            'motivation.min' => 'Motivasi magang minimal 30 karakter.',
        ]);

        $applicant = $service->register($validated, $request->file('document'));

        return redirect()
            ->route('registration.success')
            ->with('registration_number', $applicant->registration_number)
            ->with('registered_name', $applicant->full_name);
    }

    public function checkForm()
    {
        return view('public.status-check', [
            'contents' => WebsiteContent::map(),
            'settings' => WebsiteSetting::map(),
            'applicant' => null,
        ]);
    }

    public function checkStatus(Request $request)
    {
        $validated = $request->validate([
            'registration_number' => ['required', 'string', 'max:40'],
            'identity_number' => ['required', 'string', 'max:50'],
        ], [
            'registration_number.required' => 'Nomor registrasi wajib diisi.',
            'identity_number.required' => 'NIM/NIS wajib diisi.',
        ]);

        $applicant = Applicant::query()
            ->with('period')
            ->where('registration_number', trim($validated['registration_number']))
            ->where('identity_number', trim($validated['identity_number']))
            ->first();

        if (! $applicant) {
            throw ValidationException::withMessages([
                'registration_number' => 'Nomor registrasi atau NIM/NIS tidak cocok.',
            ]);
        }

        return view('public.status-check', [
            'contents' => WebsiteContent::map(),
            'settings' => WebsiteSetting::map(),
            'applicant' => $applicant,
        ]);
    }

    public function success(Request $request)
    {
        $registrationNumber = $request->session()->get('registration_number');

        if (! $registrationNumber) {
            return redirect()->route('registration.create');
        }

        $applicant = Applicant::query()
            ->with('period')
            ->where('registration_number', $registrationNumber)
            ->first();

        return view('public.registration-success', [
            'contents' => WebsiteContent::map(),
            'settings' => WebsiteSetting::map(),
            'applicant' => $applicant,
            'registrationNumber' => $registrationNumber,
        ]);
    }
}
