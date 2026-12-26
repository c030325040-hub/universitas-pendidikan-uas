@extends('layouts.admin')

@section('title', 'Pengumuman')
@section('heading', 'Manajemen Pengumuman')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-space-3">
    <p class="font-body text-body-sm text-slate">Kelola pengumuman resmi kampus.</p>
    <a href="{{ route('admin.announcements.create') }}" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">
        Tambah Pengumuman
    </a>
</div>

<form method="GET" action="{{ route('admin.announcements.index') }}" class="bg-white border border-silver p-space-4 flex flex-col gap-space-3">
    <div class="flex flex-col gap-space-1">
        <label for="search" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Pencarian</label>
        <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Cari judul pengumuman..."
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>
    <div class="flex flex-wrap items-end gap-space-3">
        <div class="flex flex-col gap-space-1">
            <label for="status" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Status</label>
            <select id="status" name="status" class="min-w-[140px] px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
                <option value="all" @selected($status === 'all' || $status === '')>Semua</option>
                <option value="published" @selected($status === 'published')>Published</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
        </div>
        <button type="submit" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">Terapkan</button>
        <a href="{{ route('admin.announcements.index') }}" class="bg-white text-charcoal border border-silver px-space-4 py-space-2 font-label text-label-md hover:border-accent transition-colors duration-state-change">Reset</a>
    </div>
</form>

<div class="bg-white border border-silver overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-ash border-b-2 border-charcoal">
            <tr>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Judul</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Tanggal</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Status</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-silver">
            @forelse ($announcements as $announcement)
                <tr class="hover:bg-accent-light transition-colors duration-link-hover">
                    <td class="py-space-2 px-space-4">
                        <p class="font-body text-body-sm text-noir">{{ $announcement->title }}</p>
                        <p class="font-mono text-mono-sm text-slate">{{ $announcement->slug }}</p>
                    </td>
                    <td class="py-space-2 px-space-4 font-body text-body-sm text-charcoal tabular-nums">{{ $announcement->published_date?->format('d-m-Y') }}</td>
                    <td class="py-space-2 px-space-4">
                        <span class="font-label text-label-sm uppercase tracking-wider {{ $announcement->status === 'published' ? 'text-success' : 'text-slate' }}">{{ $announcement->status }}</span>
                    </td>
                    <td class="py-space-2 px-space-4">
                        <div class="flex items-center justify-end gap-space-2">
                            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="border border-silver bg-white text-charcoal px-space-3 py-space-1 font-label text-label-sm hover:border-accent transition-colors duration-state-change">Edit</a>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="border border-danger bg-white text-danger px-space-3 py-space-1 font-label text-label-sm hover:bg-danger hover:text-on-danger transition-colors duration-state-change">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-space-8 px-space-4 text-center font-body text-body-md text-slate">Belum ada pengumuman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('admin.partials.pagination', ['paginator' => $announcements])
@endsection
