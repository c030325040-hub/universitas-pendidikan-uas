@extends('layouts.admin')

@section('title', 'Edit Pengumuman')
@section('heading', 'Edit Pengumuman')

@section('content')
<div class="bg-white border border-silver p-space-6 max-w-3xl">
    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data" class="flex flex-col gap-space-4">
        @csrf
        @method('PUT')
        @include('admin.announcements._form', ['announcementItem' => $announcement])
        <div class="flex flex-wrap gap-space-3 pt-space-2">
            <button type="submit" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">Perbarui</button>
            <a href="{{ route('admin.announcements.index') }}" class="bg-white text-charcoal border border-silver px-space-4 py-space-2 font-label text-label-md hover:border-accent transition-colors duration-state-change">Batal</a>
        </div>
    </form>
</div>
@endsection
