<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $query = Facility::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $facilities = $query->orderBy('name', 'asc')->paginate(10)->withQueryString();

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = Facility::generateUniqueSlug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image_file')) {
            $validated['image'] = MediaStorageService::store($request->file('image_file'), 'facilities');
        }

        Facility::create($validated);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = Facility::generateUniqueSlug($validated['name'], $facility->id);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image_file')) {
            MediaStorageService::delete($facility->image);
            $validated['image'] = MediaStorageService::store($request->file('image_file'), 'facilities');
        }

        $facility->update($validated);

        return redirect()->route('admin.facilities.index')->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        MediaStorageService::delete($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
