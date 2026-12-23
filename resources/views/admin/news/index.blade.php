@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page_title', 'Kelola Berita Kampus')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.berita.index') }}" class="flex gap-2 flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul berita..." class="rounded-xl border border-outline bg-white px-3 py-2 text-sm flex-1">
                <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white font-bold text-sm">Cari</button>
            </form>
            <a href="{{ route('admin.berita.create') }}" class="px-5 py-2.5 rounded-xl bg-accent text-on-accent font-bold text-sm hover:bg-accent-bright text-center shrink-0">+ Tambah Berita</a>
        </div>

        <div class="bg-white rounded-2xl border border-outline-variant overflow-x-auto shadow-xs">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface border-b border-outline-variant text-xs uppercase text-text-secondary">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Judul</th>
                        <th class="px-5 py-3.5 font-bold">Penulis</th>
                        <th class="px-5 py-3.5 font-bold">Status</th>
                        <th class="px-5 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($newsList as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-bold text-slate-900">{{ $item->title }}</td>
                            <td class="px-5 py-4 text-xs text-text-secondary">{{ $item->user?->name ?? 'Admin' }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $item->is_published ? 'bg-success-container text-success' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->is_published ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.berita.edit', $item) }}" class="text-xs font-bold text-primary hover:underline">Edit</a>
                                <form action="{{ route('admin.berita.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-error hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-text-secondary">Belum ada berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $newsList->links() }}</div>
    </div>
@endsection
