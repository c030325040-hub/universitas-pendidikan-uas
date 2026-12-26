@extends('layouts.admin')

@section('title', 'Program Studi')
@section('heading', 'Program Studi')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-space-3">
    <p class="font-body text-body-sm text-slate">Kelola data program studi.</p>
    <a href="{{ route('admin.study-programs.create') }}" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">Tambah Program Studi</a>
</div>

<form method="GET" action="{{ route('admin.study-programs.index') }}" class="bg-white border border-silver p-space-4 flex flex-wrap items-end gap-space-3">
    <div class="flex flex-col gap-space-1 flex-1 min-w-[220px]">
        <label for="search" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Pencarian</label>
        <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Cari nama atau jenjang..."
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>
    <button type="submit" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">Cari</button>
    <a href="{{ route('admin.study-programs.index') }}" class="bg-white text-charcoal border border-silver px-space-4 py-space-2 font-label text-label-md hover:border-accent transition-colors duration-state-change">Reset</a>
</form>

<div class="bg-white border border-silver overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-ash border-b-2 border-charcoal">
            <tr>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Nama</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Jenjang</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Semester</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Mata Kuliah</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-silver">
            @forelse ($programs as $program)
                <tr class="hover:bg-accent-light transition-colors duration-link-hover">
                    <td class="py-space-2 px-space-4">
                        <p class="font-body text-body-sm text-noir">{{ $program->name }}</p>
                        <p class="font-body text-body-sm text-slate">{{ \Illuminate\Support\Str::limit($program->description, 70) }}</p>
                    </td>
                    <td class="py-space-2 px-space-4 font-body text-body-sm text-charcoal">{{ $program->level }}</td>
                    <td class="py-space-2 px-space-4 font-body text-body-sm text-charcoal tabular-nums">{{ $program->total_semesters }}</td>
                    <td class="py-space-2 px-space-4 font-body text-body-sm text-charcoal tabular-nums">{{ $program->total_courses }}</td>
                    <td class="py-space-2 px-space-4">
                        <div class="flex items-center justify-end gap-space-2">
                            <a href="{{ route('admin.study-programs.edit', $program) }}" class="border border-silver bg-white text-charcoal px-space-3 py-space-1 font-label text-label-sm hover:border-accent transition-colors duration-state-change">Edit</a>
                            <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" onsubmit="return confirm('Hapus program studi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="border border-danger bg-white text-danger px-space-3 py-space-1 font-label text-label-sm hover:bg-danger hover:text-on-danger transition-colors duration-state-change">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-space-8 px-space-4 text-center font-body text-body-md text-slate">Belum ada program studi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('admin.partials.pagination', ['paginator' => $programs])
@endsection
