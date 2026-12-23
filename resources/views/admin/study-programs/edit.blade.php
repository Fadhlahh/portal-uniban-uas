@extends('layouts.admin')

@section('title', 'Edit Program Studi')
@section('page_title', 'Edit Program Studi')

@section('content')
    <div class="max-w-3xl bg-white p-6 sm:p-8 rounded-2xl border border-outline-variant shadow-xs">
        <form action="{{ route('admin.program-studi.update', $studyProgram) }}" method="POST" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Program Studi</label>
                <input type="text" name="name" value="{{ old('name', $studyProgram->name) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Fakultas</label>
                <input type="text" name="faculty" value="{{ old('faculty', $studyProgram->faculty) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenjang</label>
                    <select name="degree_level" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm bg-white">
                        @foreach(['D3', 'D4', 'S1', 'S2'] as $deg)
                            <option value="{{ $deg }}" {{ old('degree_level', $studyProgram->degree_level) === $deg ? 'selected' : '' }}>{{ $deg }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Akreditasi</label>
                    <select name="accreditation" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm bg-white">
                        @foreach(['Unggul', 'Baik Sekali', 'Baik', 'A', 'B'] as $acc)
                            <option value="{{ $acc }}" {{ old('accreditation', $studyProgram->accreditation) === $acc ? 'selected' : '' }}>{{ $acc }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="4" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('description', $studyProgram->description) }}</textarea>
            </div>
            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $studyProgram->is_active) ? 'checked' : '' }} class="rounded border-outline text-primary">
                Aktif
            </label>
            <div class="pt-4 border-t border-slate-100 flex gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm">Perbarui</button>
                <a href="{{ route('admin.program-studi.index') }}" class="px-6 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
