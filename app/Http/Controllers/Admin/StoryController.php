<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\InternshipStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StoryController extends Controller
{
    public function index()
    {
        return view('admin.stories.index', ['stories' => InternshipStory::query()->latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('team_photo')) $data['team_photo_path'] = $request->file('team_photo')->store('stories', 'public');
        InternshipStory::create($data);
        ActivityLog::record('story.created', 'Menambahkan cerita/produk magang.', null, Auth::guard('admin')->id());
        return back()->with('success', 'Cerita dan produk magang berhasil ditambahkan.');
    }

    public function update(Request $request, InternshipStory $story)
    {
        $data = $this->validated($request, false);
        if ($request->hasFile('team_photo')) {
            if ($story->team_photo_path) Storage::disk('public')->delete($story->team_photo_path);
            $data['team_photo_path'] = $request->file('team_photo')->store('stories', 'public');
        }
        $story->update($data);
        ActivityLog::record('story.updated', 'Memperbarui cerita/produk magang.', $story->id, Auth::guard('admin')->id());
        return back()->with('success', 'Cerita dan produk magang berhasil diperbarui.');
    }

    public function destroy(InternshipStory $story)
    {
        if ($story->team_photo_path) Storage::disk('public')->delete($story->team_photo_path);
        $story->delete();
        ActivityLog::record('story.deleted', 'Menghapus cerita/produk magang.', null, Auth::guard('admin')->id());
        return back()->with('success', 'Konten berhasil dihapus.');
    }

    private function validated(Request $request, bool $photoRequired = true): array
    {
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:150'],
            'institution' => ['required', 'string', 'max:150'],
            'quote' => ['nullable', 'string', 'max:2000'],
            'product_name' => ['nullable', 'string', 'max:150'],
            'product_description' => ['nullable', 'string', 'max:2000'],
            'team_photo' => [$photoRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        unset($data['team_photo']);
        return $data;
    }
}
