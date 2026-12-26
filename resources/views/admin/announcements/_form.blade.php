@include('admin.partials.errors')

@php
    $editing = $announcementItem !== null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-4">
    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="title" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Judul</label>
        <input id="title" name="title" type="text" value="{{ old('title', $announcementItem->title ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-md text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
        @if ($editing)
            <p class="font-mono text-mono-sm text-slate">Slug: {{ $announcementItem->slug }}</p>
        @endif
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="published_date" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Tanggal Terbit</label>
        <input id="published_date" name="published_date" type="date" value="{{ old('published_date', isset($announcementItem->published_date) ? $announcementItem->published_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="status" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Status</label>
        <select id="status" name="status" required class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            <option value="published" @selected(old('status', $announcementItem->status ?? 'published') === 'published')>Published</option>
            <option value="draft" @selected(old('status', $announcementItem->status ?? 'published') === 'draft')>Draft</option>
        </select>
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="image" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Gambar {{ $editing ? '(opsional)' : '' }}</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
        <p class="font-body text-body-sm text-slate">Format JPG/PNG, maksimal 2 MB.</p>
        @if ($editing && $announcementItem->image_path)
            <p class="font-body text-body-sm text-slate">Gambar saat ini: <span class="font-mono text-mono-sm">{{ $announcementItem->image_path }}</span></p>
        @endif
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="excerpt" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Ringkasan</label>
        <textarea id="excerpt" name="excerpt" rows="2" maxlength="500"
                  class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('excerpt', $announcementItem->excerpt ?? '') }}</textarea>
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="content" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Konten (HTML)</label>
        <textarea id="content" name="content" rows="12" required
                  class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('content', $announcementItem->content ?? '') }}</textarea>
    </div>
</div>
