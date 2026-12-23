@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page_title', 'Edit Berita Kampus')

@section('content')
    <div class="max-w-3xl bg-white p-6 sm:p-8 rounded-2xl border border-outline-variant shadow-xs">
        <form action="{{ route('admin.berita.update', $news) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Berita</label>
                <input type="text" name="title" value="{{ old('title', $news->title) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Ringkasan (Excerpt)</label>
                <textarea name="excerpt" rows="2" class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('excerpt', $news->excerpt) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Berita</label>
                <textarea name="content" rows="6" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('content', $news->content) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Ganti Gambar Sampul (Opsional)</label>
                <input type="file" name="thumbnail_file" accept="image/*" class="text-sm text-slate-600">
            </div>
            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $news->is_published) ? 'checked' : '' }} class="rounded border-outline text-primary">
                Terbitkan Berita
            </label>
            <div class="pt-4 border-t border-slate-100 flex gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm">Perbarui Berita</button>
                <a href="{{ route('admin.berita.index') }}" class="px-6 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
