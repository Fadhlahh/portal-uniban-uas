@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Pengguna Baru')

@section('content')
    <div class="max-w-2xl bg-white p-6 sm:p-8 rounded-2xl border border-outline-variant shadow-xs">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                @error('name') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                @error('email') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Peran (Role)</label>
                <select name="role" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm bg-white">
                    <option value="editor" {{ old('role') === 'editor' ? 'selected' : '' }}>Editor</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password (Min. 8 Karakter)</label>
                    <input type="password" name="password" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                    @error('password') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                </div>
            </div>
            <div class="pt-4 border-t border-slate-100 flex gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
