@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('page_title', 'Kelola Pengumuman Resmi')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.pengumuman.index') }}" class="flex gap-2 flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengumuman..." class="rounded-xl border border-outline bg-white px-3 py-2 text-sm flex-1">
                <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white font-bold text-sm">Cari</button>
            </form>
            <a href="{{ route('admin.pengumuman.create') }}" class="px-5 py-2.5 rounded-xl bg-accent text-on-accent font-bold text-sm hover:bg-accent-bright text-center shrink-0">+ Tambah Pengumuman</a>
        </div>

        <div class="bg-white rounded-2xl border border-outline-variant overflow-x-auto shadow-xs">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface border-b border-outline-variant text-xs uppercase text-text-secondary">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Judul</th>
                        <th class="px-5 py-3.5 font-bold">Kategori</th>
                        <th class="px-5 py-3.5 font-bold">Status</th>
                        <th class="px-5 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($announcements as $ann)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-bold text-slate-900">
                                @if($ann->is_pinned) <span class="px-1.5 py-0.5 rounded bg-accent text-on-accent text-[10px] mr-1">PIN</span> @endif
                                {{ $ann->title }}
                            </td>
                            <td class="px-5 py-4 text-xs font-semibold text-primary">{{ $ann->category }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $ann->is_published ? 'bg-success-container text-success' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $ann->is_published ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.pengumuman.edit', $ann) }}" class="text-xs font-bold text-primary hover:underline">Edit</a>
                                <form action="{{ route('admin.pengumuman.destroy', $ann) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-error hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-text-secondary">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $announcements->links() }}</div>
    </div>
@endsection
