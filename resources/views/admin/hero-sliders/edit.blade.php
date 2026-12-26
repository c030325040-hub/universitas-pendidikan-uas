@extends('layouts.admin')

@section('title', 'Edit Hero Slider')
@section('heading', 'Edit Hero Slider')

@section('content')
<div class="bg-white border border-silver p-space-6 max-w-3xl">
    <form method="POST" action="{{ route('admin.hero-sliders.update', $heroSlider) }}" enctype="multipart/form-data" class="flex flex-col gap-space-4">
        @csrf
        @method('PUT')
        @include('admin.hero-sliders._form', ['slider' => $heroSlider])
        <div class="flex flex-wrap gap-space-3 pt-space-2">
            <button type="submit" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">Perbarui</button>
            <a href="{{ route('admin.hero-sliders.index') }}" class="bg-white text-charcoal border border-silver px-space-4 py-space-2 font-label text-label-md hover:border-accent transition-colors duration-state-change">Batal</a>
        </div>
    </form>
</div>
@endsection
