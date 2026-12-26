@extends('layouts.admin')

@section('title', 'Hero Slider')
@section('heading', 'Hero Slider')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-space-3">
    <p class="font-body text-body-sm text-slate">Kelola slide utama halaman beranda.</p>
    <a href="{{ route('admin.hero-sliders.create') }}" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">Tambah Slide</a>
</div>

<div class="bg-white border border-silver overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-ash border-b-2 border-charcoal">
            <tr>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Urutan</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Judul</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Tautan</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Aktif</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-silver">
            @forelse ($sliders as $slider)
                <tr class="hover:bg-accent-light transition-colors duration-link-hover">
                    <td class="py-space-2 px-space-4 font-mono text-mono-sm text-noir tabular-nums">{{ $slider->order }}</td>
                    <td class="py-space-2 px-space-4">
                        <p class="font-body text-body-sm text-noir">{{ $slider->title }}</p>
                        <p class="font-body text-body-sm text-slate">{{ \Illuminate\Support\Str::limit($slider->subtitle, 60) }}</p>
                    </td>
                    <td class="py-space-2 px-space-4 font-body text-body-sm text-charcoal">{{ $slider->link_url ?: '-' }}</td>
                    <td class="py-space-2 px-space-4 font-label text-label-sm uppercase tracking-wider {{ $slider->is_active ? 'text-success' : 'text-slate' }}">{{ $slider->is_active ? 'Ya' : 'Tidak' }}</td>
                    <td class="py-space-2 px-space-4">
                        <div class="flex items-center justify-end gap-space-2">
                            <a href="{{ route('admin.hero-sliders.edit', $slider) }}" class="border border-silver bg-white text-charcoal px-space-3 py-space-1 font-label text-label-sm hover:border-accent transition-colors duration-state-change">Edit</a>
                            <form method="POST" action="{{ route('admin.hero-sliders.destroy', $slider) }}" onsubmit="return confirm('Hapus slide ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="border border-danger bg-white text-danger px-space-3 py-space-1 font-label text-label-sm hover:bg-danger hover:text-on-danger transition-colors duration-state-change">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-space-8 px-space-4 text-center font-body text-body-md text-slate">Belum ada slide.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('admin.partials.pagination', ['paginator' => $sliders])
@endsection
