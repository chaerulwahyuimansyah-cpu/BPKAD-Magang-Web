<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\WebsiteContent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index()
    {
        $disk = Storage::disk('public');

        $gallery = collect($disk->files('gallery'))
            ->map(fn (string $path) => [
                'path' => $path,
                'filename' => basename($path),
                'url' => $disk->url($path),
                'size' => $disk->size($path),
                'uploaded_at' => Carbon::createFromTimestamp($disk->lastModified($path)),
            ])
            ->sortByDesc('uploaded_at')
            ->values();

        return view('admin.media.index', [
            'heroImage' => WebsiteContent::get('hero_image'),
            'profileImage' => WebsiteContent::get('profile_image'),
            'gallery' => $gallery,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 4 MB.',
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        ActivityLog::record(
            'media.uploaded',
            'Mengunggah gambar galeri '.basename($path).'.',
            null,
            Auth::guard('admin')->id(),
        );

        return back()->with('success', 'Gambar galeri berhasil diunggah.');
    }

    public function destroy(string $filename)
    {
        $path = 'gallery/'.basename($filename);

        $referenced = array_filter([
            WebsiteContent::get('hero_image'),
            WebsiteContent::get('profile_image'),
        ]);

        if (in_array($path, $referenced, true)) {
            return back()->with('error', 'Gambar ini masih digunakan di website dan tidak dapat dihapus dari galeri.');
        }

        if (! Storage::disk('public')->exists($path)) {
            abort(404, 'Gambar galeri tidak ditemukan.');
        }

        Storage::disk('public')->delete($path);

        ActivityLog::record(
            'media.deleted',
            'Menghapus gambar galeri '.basename($path).'.',
            null,
            Auth::guard('admin')->id(),
        );

        return back()->with('success', 'Gambar galeri berhasil dihapus.');
    }
}
