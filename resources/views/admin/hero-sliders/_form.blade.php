@include('admin.partials.errors')

@php
    $editing = $slider !== null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-4">
    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="title" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Judul</label>
        <input id="title" name="title" type="text" value="{{ old('title', $slider->title ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-md text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="subtitle" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Subjudul</label>
        <textarea id="subtitle" name="subtitle" rows="3"
                  class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('subtitle', $slider->subtitle ?? '') }}</textarea>
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="image" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Gambar {{ $editing ? '(opsional)' : '' }}</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png" @if (!$editing) required @endif
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
        <p class="font-body text-body-sm text-slate">Format JPG/PNG, maksimal 2 MB.</p>
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="link_url" class="font-label text-label-sm uppercase tracking-wider text-charcoal">URL Tautan</label>
        <input id="link_url" name="link_url" type="text" value="{{ old('link_url', $slider->link_url ?? '') }}" maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="order" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Urutan</label>
        <input id="order" name="order" type="number" min="0" value="{{ old('order', $slider->order ?? 0) }}" required
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex items-center gap-space-2 md:pt-space-6">
        <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $slider->is_active ?? true))
               class="border-silver text-accent focus:ring-0">
        <label for="is_active" class="font-body text-body-sm text-charcoal">Aktifkan slide</label>
    </div>
</div>
