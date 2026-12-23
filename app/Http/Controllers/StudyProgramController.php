<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $query = StudyProgram::query();

        if ($request->filled('degree') && $request->degree !== 'Semua') {
            $query->where('degree_level', $request->degree);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $programs = $query->orderBy('name', 'asc')->paginate(10)->withQueryString();

        return view('admin.study-programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'faculty' => ['required', 'string', 'max:150'],
            'degree_level' => ['required', Rule::in(['D3', 'D4', 'S1', 'S2'])],
            'accreditation' => ['required', Rule::in(['Unggul', 'Baik Sekali', 'Baik', 'A', 'B'])],
            'description' => ['required', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = StudyProgram::generateUniqueSlug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        StudyProgram::create($validated);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'faculty' => ['required', 'string', 'max:150'],
            'degree_level' => ['required', Rule::in(['D3', 'D4', 'S1', 'S2'])],
            'accreditation' => ['required', Rule::in(['Unggul', 'Baik Sekali', 'Baik', 'A', 'B'])],
            'description' => ['required', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = StudyProgram::generateUniqueSlug($validated['name'], $studyProgram->id);
        $validated['is_active'] = $request->boolean('is_active');

        $studyProgram->update($validated);

        return redirect()->route('admin.study-programs.index')->with('success', 'Data Program Studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();
        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil dihapus.');
    }
}
