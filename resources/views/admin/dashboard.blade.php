@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-4">
    <div class="bg-white border border-silver p-space-6 flex flex-col gap-space-2">
        <p class="font-label text-label-sm uppercase tracking-wider text-slate">Perangkat Ajar</p>
        <p class="font-headline text-headline-md text-noir tabular-nums">{{ $stats['teaching_materials'] }}</p>
    </div>
    <div class="bg-white border border-silver p-space-6 flex flex-col gap-space-2">
        <p class="font-label text-label-sm uppercase tracking-wider text-slate">Berita</p>
        <p class="font-headline text-headline-md text-noir tabular-nums">{{ $stats['news'] }}</p>
    </div>
    <div class="bg-white border border-silver p-space-6 flex flex-col gap-space-2">
        <p class="font-label text-label-sm uppercase tracking-wider text-slate">Pengumuman</p>
        <p class="font-headline text-headline-md text-noir tabular-nums">{{ $stats['announcements'] }}</p>
    </div>
    <div class="bg-white border border-silver p-space-6 flex flex-col gap-space-2">
        <p class="font-label text-label-sm uppercase tracking-wider text-slate">Program Studi</p>
        <p class="font-headline text-headline-md text-noir tabular-nums">{{ $stats['study_programs'] }}</p>
    </div>
    <div class="bg-white border border-silver p-space-6 flex flex-col gap-space-2">
        <p class="font-label text-label-sm uppercase tracking-wider text-slate">Fasilitas</p>
        <p class="font-headline text-headline-md text-noir tabular-nums">{{ $stats['facilities'] }}</p>
    </div>
</div>

<div class="bg-white border border-silver p-space-6 flex flex-col gap-space-4">
    <h2 class="font-headline text-title-lg text-noir">Aksi Cepat</h2>
    <div class="flex flex-wrap gap-space-3">
        @can('perangkatajar.tambah')
        <a href="{{ route('admin.teaching-materials.create') }}" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">Tambah Perangkat Ajar</a>
        @endcan
        @can('berita.kelola')
        <a href="{{ route('admin.news.create') }}" class="bg-white text-charcoal border border-silver px-space-4 py-space-2 font-label text-label-md hover:border-accent transition-colors duration-state-change">Tambah Berita</a>
        @endcan
        @can('pengumuman.kelola')
        <a href="{{ route('admin.announcements.create') }}" class="bg-white text-charcoal border border-silver px-space-4 py-space-2 font-label text-label-md hover:border-accent transition-colors duration-state-change">Tambah Pengumuman</a>
        @endcan
    </div>
</div>
@endsection
