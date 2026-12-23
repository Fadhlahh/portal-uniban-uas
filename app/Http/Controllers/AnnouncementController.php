<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Announcement::with('user');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $announcements = $query->latest()->paginate(10)->withQueryString();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:50'],
            'content' => ['required', 'string'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'is_pinned' => ['boolean'],
            'is_published' => ['boolean'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Announcement::generateUniqueSlug($validated['title']);
        $validated['is_pinned'] = $request->boolean('is_pinned');
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        if ($request->hasFile('image_file')) {
            $validated['image'] = MediaStorageService::store($request->file('image_file'), 'announcements');
        }

        Announcement::create($validated);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil disimpan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:50'],
            'content' => ['required', 'string'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'is_pinned' => ['boolean'],
            'is_published' => ['boolean'],
        ]);

        $validated['slug'] = Announcement::generateUniqueSlug($validated['title'], $announcement->id);
        $validated['is_pinned'] = $request->boolean('is_pinned');
        $validated['is_published'] = $request->boolean('is_published');

        if ($validated['is_published'] && ! $announcement->published_at) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('image_file')) {
            MediaStorageService::delete($announcement->image);
            $validated['image'] = MediaStorageService::store($request->file('image_file'), 'announcements');
        }

        $announcement->update($validated);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        MediaStorageService::delete($announcement->image);
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
