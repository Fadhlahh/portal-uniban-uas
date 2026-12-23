@extends('layouts.admin')

@section('title', 'Tambah Agenda Akademik')
@section('page_title', 'Tambah Agenda Kalender Akademik')

@section('content')
    <div class="max-w-3xl bg-white p-6 sm:p-8 rounded-2xl border border-outline-variant shadow-xs">
        <form action="{{ route('admin.kalender-akademik.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Kegiatan</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                @error('title') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tahun Akademik</label>
                    <input type="text" name="academic_year" value="{{ old('academic_year', '2026/2027') }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                    @error('academic_year') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Semester</label>
                    <select name="semester" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm bg-white">
                        @foreach(['Ganjil', 'Genap', 'Pendek'] as $sem)
                            <option value="{{ $sem }}" {{ old('semester') === $sem ? 'selected' : '' }}>{{ $sem }}</option>
                        @endforeach
                    </select>
                    @error('semester') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori</label>
                    <select name="category" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm bg-white">
                        @foreach(['Registrasi', 'Perkuliahan', 'Ujian', 'Wisuda', 'Libur Akademik'] as $cat)
                            <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                    @error('start_date') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                    @error('end_date') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('description') }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }} class="rounded border-outline text-primary">
                Terbitkan ke Portal Publik
            </label>

            <div class="pt-4 border-t border-slate-100 flex gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm hover:bg-primary-hover">Simpan Agenda</button>
                <a href="{{ route('admin.kalender-akademik.index') }}" class="px-6 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
