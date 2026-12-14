<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\WebsiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function index()
    {
        return view('admin.contents.index', [
            'contents' => WebsiteContent::map(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_title' => ['required', 'string', 'max:150'],
            'hero_title' => ['required', 'string', 'max:200'],
            'hero_subtitle' => ['nullable', 'string', 'max:200'],
            'hero_description' => ['required', 'string', 'max:1000'],
            'about_title' => ['required', 'string', 'max:200'],
            'about_description' => ['required', 'string', 'max:3000'],
            'requirements' => ['required', 'string', 'max:5000'],
            'registration_intro' => ['required', 'string', 'max:1500'],
            'faq_items' => ['nullable', 'string', 'max:5000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'remove_profile_image' => ['nullable', 'boolean'],
        ], [
            'hero_image.image' => 'Foto hero harus berupa gambar.',
            'hero_image.mimes' => 'Format foto hero harus JPG, PNG, atau WEBP.',
            'hero_image.max' => 'Ukuran foto hero maksimal 4 MB.',
            'profile_image.image' => 'Foto profil harus berupa gambar.',
            'profile_image.mimes' => 'Format foto profil harus JPG, PNG, atau WEBP.',
            'profile_image.max' => 'Ukuran foto profil maksimal 4 MB.',
        ]);

        foreach (['site_title', 'hero_title', 'hero_subtitle', 'hero_description', 'about_title', 'about_description', 'requirements', 'registration_intro', 'faq_items'] as $key) {
            WebsiteContent::set($key, $validated[$key] ?? null);
        }

        if ($request->hasFile('hero_image')) {
            $oldPath = WebsiteContent::get('hero_image');

            $newPath = $request->file('hero_image')->store('website', 'public');

            if ($oldPath && str_starts_with($oldPath, 'website/')) {
                Storage::disk('public')->delete($oldPath);
            }

            WebsiteContent::set('hero_image', $newPath, 'image');
        } elseif ($request->boolean('remove_hero_image')) {
            $oldPath = WebsiteContent::get('hero_image');

            if ($oldPath && str_starts_with($oldPath, 'website/')) {
                Storage::disk('public')->delete($oldPath);
            }

            WebsiteContent::set('hero_image', null, 'image');
        }

        if ($request->hasFile('profile_image')) {
            $oldPath = WebsiteContent::get('profile_image');

            $newPath = $request->file('profile_image')->store('website', 'public');

            if ($oldPath && str_starts_with($oldPath, 'website/')) {
                Storage::disk('public')->delete($oldPath);
            }

            WebsiteContent::set('profile_image', $newPath, 'image');
        } elseif ($request->boolean('remove_profile_image')) {
            $oldPath = WebsiteContent::get('profile_image');

            if ($oldPath && str_starts_with($oldPath, 'website/')) {
                Storage::disk('public')->delete($oldPath);
            }

            WebsiteContent::set('profile_image', null, 'image');
        }

        ActivityLog::record(
            'content.updated',
            'Memperbarui konten halaman website.',
            null,
            Auth::guard('admin')->id(),
        );

        return redirect()->route('admin.contents.index')->with('success', 'Konten website berhasil diperbarui.');
    }
}
