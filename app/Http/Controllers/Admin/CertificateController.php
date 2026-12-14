<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $term = trim($request->string('search')->toString());
        return view('admin.certificates.index', [
            'term' => $term,
            'certificates' => Certificate::query()
                ->when($term !== '', fn ($query) => $query->where(fn ($q) => $q
                    ->where('full_name', 'like', '%'.$term.'%')
                    ->orWhere('institution', 'like', '%'.$term.'%')))
                ->latest()->paginate(20)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'institution' => ['required', 'string', 'max:150'],
            'certificate' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:10240'],
        ], [
            'certificate.mimes' => 'Sertifikat harus berupa file PDF.',
            'certificate.mimetypes' => 'Sertifikat harus berupa file PDF yang valid.',
            'certificate.max' => 'Ukuran sertifikat maksimal 10 MB.',
        ]);

        $path = $request->file('certificate')->store('certificates', 'local');
        $certificate = Certificate::create([
            'full_name' => $validated['full_name'],
            'institution' => $validated['institution'],
            'file_path' => $path,
        ]);
        ActivityLog::record('certificate.uploaded', 'Mengunggah sertifikat '.$certificate->full_name.'.', $certificate->id, Auth::guard('admin')->id());

        return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil diunggah dan tersedia di menu publik.');
    }

    public function destroy(Certificate $certificate)
    {
        Storage::disk('local')->delete($certificate->file_path);
        $name = $certificate->full_name;
        $certificate->delete();
        ActivityLog::record('certificate.deleted', 'Menghapus sertifikat '.$name.'.', null, Auth::guard('admin')->id());

        return back()->with('success', 'Sertifikat berhasil dihapus.');
    }
}
