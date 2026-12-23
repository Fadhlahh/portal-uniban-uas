@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Data Pengguna')

@section('content')
    <div class="max-w-2xl bg-white p-6 sm:p-8 rounded-2xl border border-outline-variant shadow-xs">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Peran (Role)</label>
                <select name="role" required class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm bg-white">
                    <option value="editor" {{ old('role', $user->role) === 'editor' ? 'selected' : '' }}>Editor</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru (Kosongkan jika tetap)</label>
                    <input type="password" name="password" class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm">
                </div>
            </div>
            <div class="pt-4 border-t border-slate-100 flex gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm">Perbarui</button>
                <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
