<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = News::with('user');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $newsList = $query->latest()->paginate(10)->withQueryString();

        return view('admin.news.index', compact('newsList'));
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'thumbnail_file' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['boolean'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = News::generateUniqueSlug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        if ($request->hasFile('thumbnail_file')) {
            $validated['thumbnail'] = MediaStorageService::store($request->file('thumbnail_file'), 'news');
        }

        News::create($validated);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'thumbnail_file' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['boolean'],
        ]);

        $validated['slug'] = News::generateUniqueSlug($validated['title'], $news->id);
        $validated['is_published'] = $request->boolean('is_published');
        
        if ($validated['is_published'] && ! $news->published_at) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('thumbnail_file')) {
            MediaStorageService::delete($news->thumbnail);
            $validated['thumbnail'] = MediaStorageService::store($request->file('thumbnail_file'), 'news');
        }

        $news->update($validated);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        MediaStorageService::delete($news->thumbnail);
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
