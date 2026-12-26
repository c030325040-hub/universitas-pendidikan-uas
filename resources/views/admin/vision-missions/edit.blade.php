@extends('layouts.admin')

@section('title', 'Visi & Misi')
@section('heading', 'Visi & Misi')

@section('content')
<div class="bg-white border border-silver p-space-6 max-w-3xl">
    <form method="POST" action="{{ route('admin.vision-missions.update') }}" class="flex flex-col gap-space-4">
        @csrf
        @method('PUT')
        @include('admin.partials.errors')

        <div class="flex flex-col gap-space-1">
            <label for="vision" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Visi</label>
            <textarea id="vision" name="vision" rows="4" required
                      class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('vision', $visionMission->vision ?? '') }}</textarea>
        </div>

        <div class="flex flex-col gap-space-1">
            <label for="mission" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Misi</label>
            <textarea id="mission" name="mission" rows="8" required
                      class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('mission', $visionMission->mission ?? '') }}</textarea>
        </div>

        <div class="pt-space-2">
            <button type="submit" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
