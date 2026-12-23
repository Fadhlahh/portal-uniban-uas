@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna (RBAC)')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2 flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="rounded-xl border border-outline bg-white px-3 py-2 text-sm flex-1">
                <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white font-bold text-sm">Cari</button>
            </form>
            <a href="{{ route('admin.users.create') }}" class="px-5 py-2.5 rounded-xl bg-accent text-on-accent font-bold text-sm hover:bg-accent-bright text-center shrink-0">+ Tambah Pengguna</a>
        </div>

        <div class="bg-white rounded-2xl border border-outline-variant overflow-x-auto shadow-xs">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface border-b border-outline-variant text-xs uppercase text-text-secondary">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Nama</th>
                        <th class="px-5 py-3.5 font-bold">Email</th>
                        <th class="px-5 py-3.5 font-bold">Peran (Role)</th>
                        <th class="px-5 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-bold text-slate-900">{{ $user->name }}</td>
                            <td class="px-5 py-4 text-xs text-text-secondary">{{ $user->email }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold uppercase {{ $user->isAdmin() ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-xs font-bold text-primary hover:underline">Edit</a>
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-error hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>{{ $users->links() }}</div>
    </div>
@endsection
