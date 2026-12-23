@extends('layouts.admin')

@section('title', 'Edit Pengumuman')
@section('page_title', 'Edit Pengumuman Resmi')

@section('content')
    <div class="max-w-3xl bg-white p-6 sm:p-8 rounded-2xl border border-outline-variant shadow-xs">
        <form action="{{ route('admin.pengumuman.update', $announcement) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Pengumuman</label>
                <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $announcement->category) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Pengumuman</label>
                <textarea name="content" rows="5" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('content', $announcement->content) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Ganti Gambar (Opsional)</label>
                <input type="file" name="image_file" accept="image/*" class="text-sm text-slate-600">
            </div>
            <div class="flex gap-6">
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $announcement->is_pinned) ? 'checked' : '' }} class="rounded border-outline text-primary">
                    Sematkan (Penting)
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $announcement->is_published) ? 'checked' : '' }} class="rounded border-outline text-primary">
                    Terbitkan
                </label>
            </div>
            <div class="pt-4 border-t border-slate-100 flex gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm">Perbarui</button>
                <a href="{{ route('admin.pengumuman.index') }}" class="px-6 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
