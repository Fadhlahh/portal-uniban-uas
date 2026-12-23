<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AcademicEventController extends Controller
{
    public function index(Request $request): View
    {
        $query = AcademicEvent::with('user');

        if ($request->filled('semester') && $request->semester !== 'Semua') {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('academic_year') && $request->academic_year !== 'Semua') {
            $query->where('academic_year', $request->academic_year);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $events = $query->orderBy('start_date', 'asc')->paginate(10)->withQueryString();
        $academicYears = AcademicEvent::select('academic_year')->distinct()->pluck('academic_year');

        return view('admin.academic-events.index', compact('events', 'academicYears'));
    }

    public function create(): View
    {
        return view('admin.academic-events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'academic_year' => ['required', 'string', 'max:20'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap', 'Pendek'])],
            'category' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
            'is_published' => ['boolean'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = AcademicEvent::generateUniqueSlug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');

        AcademicEvent::create($validated);

        return redirect()->route('admin.kalender-akademik.index')->with('success', 'Agenda Kalender Akademik berhasil ditambahkan.');
    }

    public function edit(AcademicEvent $academicEvent): View
    {
        return view('admin.academic-events.edit', compact('academicEvent'));
    }

    public function update(Request $request, AcademicEvent $academicEvent): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'academic_year' => ['required', 'string', 'max:20'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap', 'Pendek'])],
            'category' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
            'is_published' => ['boolean'],
        ]);

        $validated['slug'] = AcademicEvent::generateUniqueSlug($validated['title'], $academicEvent->id);
        $validated['is_published'] = $request->boolean('is_published');

        $academicEvent->update($validated);

        return redirect()->route('admin.kalender-akademik.index')->with('success', 'Agenda Kalender Akademik berhasil diperbarui.');
    }

    public function destroy(AcademicEvent $academicEvent): RedirectResponse
    {
        $academicEvent->delete();
        return redirect()->route('admin.kalender-akademik.index')->with('success', 'Agenda Kalender Akademik berhasil dihapus.');
    }
}
