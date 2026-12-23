@extends('layouts.admin')

@section('title', 'Edit Fasilitas')
@section('page_title', 'Edit Fasilitas Kampus')

@section('content')
    <div class="max-w-3xl bg-white p-6 sm:p-8 rounded-2xl border border-outline-variant shadow-xs">
        <form action="{{ route('admin.fasilitas.update', $facility) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Fasilitas</label>
                <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori</label>
                    <input type="text" name="category" value="{{ old('category', $facility->category) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi</label>
                    <input type="text" name="location" value="{{ old('location', $facility->location) }}" class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="4" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('description', $facility->description) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Ganti Foto (Opsional)</label>
                <input type="file" name="image_file" accept="image/*" class="text-sm text-slate-600">
            </div>
            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $facility->is_active) ? 'checked' : '' }} class="rounded border-outline text-primary">
                Aktif
            </label>
            <div class="pt-4 border-t border-slate-100 flex gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm">Perbarui</button>
                <a href="{{ route('admin.fasilitas.index') }}" class="px-6 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
