@extends('layouts.admin')

@section('title', 'Pengaturan Portal')
@section('page_title', 'Pengaturan Portal & Profil UNIBAN')

@section('content')
    <div class="max-w-4xl bg-white p-6 sm:p-8 rounded-2xl border border-outline-variant shadow-xs">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Universitas</label>
                    <input type="text" name="university_name" value="{{ old('university_name', $setting->university_name) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Singkatan</label>
                    <input type="text" name="university_abbr" value="{{ old('university_abbr', $setting->university_abbr) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-4">
                <h3 class="font-bold text-sm text-primary uppercase">Hero Section</h3>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Hero</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $setting->hero_title) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Subjudul Hero</label>
                    <textarea name="hero_subtitle" rows="2" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Ganti Gambar Hero (Opsional)</label>
                    <input type="file" name="hero_image_file" accept="image/*" class="text-sm text-slate-600">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-4">
                <h3 class="font-bold text-sm text-primary uppercase">Sambutan Rektor & Visi Misi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Rektor</label>
                        <input type="text" name="rector_name" value="{{ old('rector_name', $setting->rector_name) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan</label>
                        <input type="text" name="rector_position" value="{{ old('rector_position', $setting->rector_position) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Sambutan Rektor</label>
                    <textarea name="rector_greeting" rows="3" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('rector_greeting', $setting->rector_greeting) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Ganti Foto Rektor (Opsional)</label>
                    <input type="file" name="rector_photo_file" accept="image/*" class="text-sm text-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Visi</label>
                    <textarea name="vision" rows="2" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('vision', $setting->vision) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Misi</label>
                    <textarea name="mission" rows="4" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('mission', $setting->mission) }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-4">
                <h3 class="font-bold text-sm text-primary uppercase">Kontak & Footer</h3>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Kampus</label>
                    <input type="text" name="address" value="{{ old('address', $setting->address) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}" class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email', $setting->email) }}" class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Footer</label>
                    <textarea name="footer_description" rows="2" class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">{{ old('footer_description', $setting->footer_description) }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm hover:bg-primary-hover">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
@endsection
