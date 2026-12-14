<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\ActivityLog;
use App\Models\WebsiteContent;
use App\Models\InternshipPeriod;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function uploadSop(Request $request)
    {
        $request->validate(['sop' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:20480']]);
        $old = WebsiteContent::get('sop_path');
        $path = $request->file('sop')->store('documents', 'public');
        if ($old) Storage::disk('public')->delete($old);
        WebsiteContent::set('sop_path', $path, 'file', 'SOP Magang');
        ActivityLog::record('sop.uploaded', 'Mengunggah dokumen SOP Magang.', null, Auth::guard('admin')->id());
        return back()->with('success', 'Dokumen SOP Magang berhasil diunggah.');
    }

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'period' => $request->integer('period') ?: null,
        ];

        $documents = Applicant::query()
            ->with('period')
            ->whereNotNull('document_path')
            ->search($filters['search'])
            ->period($filters['period'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $disk = Storage::disk('local');
        $documents->through(function (Applicant $applicant) use ($disk) {
            $exists = $applicant->document_path && $disk->exists($applicant->document_path);

            return [
                'applicant' => $applicant,
                'filename' => $applicant->document_path ? basename($applicant->document_path) : '-',
                'size' => $exists ? $disk->size($applicant->document_path) : null,
                'uploaded_at' => $exists ? Carbon::createFromTimestamp($disk->lastModified($applicant->document_path)) : null,
            ];
        });

        return view('admin.documents.index', [
            'documents' => $documents,
            'filters' => $filters,
            'periods' => InternshipPeriod::query()->orderByDesc('registration_start')->get(),
            'sopPath' => WebsiteContent::get('sop_path'),
        ]);
    }

    public function preview(Applicant $applicant)
    {
        if (! $applicant->document_path || ! Storage::disk('local')->exists($applicant->document_path)) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        return response()->file(Storage::disk('local')->path($applicant->document_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Surat-Pengantar-'.$applicant->registration_number.'.pdf"',
        ]);
    }
}
