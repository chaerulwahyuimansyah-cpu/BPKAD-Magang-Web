<?php

namespace App\Http\Controllers;

use App\Models\InternshipPeriod;
use App\Models\WebsiteContent;
use App\Models\WebsiteSetting;
use App\Models\InternshipStory;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    public function home()
    {
        $periods = InternshipPeriod::query()
            ->withQuotaStats()
            ->orderByDesc('is_active')
            ->orderByDesc('registration_start')
            ->get();

        $featuredPeriod = $periods->first(fn (InternshipPeriod $period) => $period->isRegistrationOpen())
            ?? $periods->first();
        $disk = Storage::disk('public');
        $homeImages = collect($disk->files('gallery'))
            ->sortByDesc(fn (string $path) => $disk->lastModified($path))
            ->take(3)
            ->map(fn (string $path) => ['filename' => basename($path), 'url' => $disk->url($path)]);

        return view('public.home', [
            'contents' => WebsiteContent::map(),
            'settings' => WebsiteSetting::map(),
            'periods' => $periods,
            'featuredPeriod' => $featuredPeriod,
            'homeStories' => InternshipStory::query()->latest()->limit(4)->get(),
            'homeCertificates' => Certificate::query()->latest()->limit(3)->get(),
            'homeImages' => $homeImages,
            'sopAvailable' => ($sopPath = WebsiteContent::get('sop_path')) && $disk->exists($sopPath),
        ]);
    }

    public function information()
    {
        $disk = Storage::disk('public');
        $galleryImages = collect($disk->files('gallery'))
            ->map(fn (string $path) => [
                'path' => $path,
                'url' => $disk->url($path),
                'last_modified' => $disk->lastModified($path),
            ])
            ->sortByDesc('last_modified')
            ->take(8)
            ->values();

        return view('public.information', [
            'contents' => WebsiteContent::map(),
            'settings' => WebsiteSetting::map(),
            'galleryImages' => $galleryImages,
            'periods' => InternshipPeriod::query()
                ->withQuotaStats()
                ->orderByDesc('is_active')
                ->orderByDesc('registration_start')
                ->get(),
        ]);
    }

    public function quota()
    {
        $periods = InternshipPeriod::query()
            ->withQuotaStats()
            ->orderByDesc('is_active')
            ->orderByDesc('registration_start')
            ->get();

        return view('public.quota', [
            'contents' => WebsiteContent::map(),
            'settings' => WebsiteSetting::map(),
            'periods' => $periods,
        ]);
    }

    public function documentation()
    {
        $disk = Storage::disk('public');
        $images = collect($disk->files('gallery'))->map(fn (string $path) => [
            'filename' => basename($path), 'url' => $disk->url($path),
            'uploaded_at' => $disk->lastModified($path),
        ])->sortByDesc('uploaded_at')->values();

        return view('public.documentation', compact('images'));
    }

    public function downloadPhoto(string $filename): StreamedResponse
    {
        $path = 'gallery/'.basename($filename);
        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->download($path, basename($filename));
    }

    public function sop()
    {
        $path = WebsiteContent::get('sop_path');
        return view('public.sop', ['available' => $path && Storage::disk('public')->exists($path)]);
    }

    public function downloadSop(): StreamedResponse
    {
        $path = WebsiteContent::get('sop_path');
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->download($path, 'SOP-Magang.pdf');
    }

    public function stories()
    {
        return view('public.stories', ['stories' => InternshipStory::query()->latest()->get()]);
    }

    public function certificates(Request $request)
    {
        $term = trim($request->string('search')->toString());
        $certificates = Certificate::query()
            ->when($term !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('full_name', 'like', '%'.$term.'%')
                ->orWhere('institution', 'like', '%'.$term.'%')))
            ->orderBy('full_name')->paginate(15)->withQueryString();

        return view('public.certificates', compact('certificates', 'term'));
    }

    public function downloadCertificate(Certificate $certificate): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($certificate->file_path), 404);

        return Storage::disk('local')->download($certificate->file_path, 'Sertifikat-'.$certificate->full_name.'.pdf');
    }
}
