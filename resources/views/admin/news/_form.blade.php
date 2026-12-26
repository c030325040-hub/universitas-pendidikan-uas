@include('admin.partials.errors')

@php
    $editing = $newsItem !== null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-4">
    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="title" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Judul</label>
        <input id="title" name="title" type="text" value="{{ old('title', $newsItem->title ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-md text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
        @if ($editing)
            <p class="font-mono text-mono-sm text-slate">Slug: {{ $newsItem->slug }}</p>
        @endif
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="category" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Kategori</label>
        <input id="category" name="category" type="text" value="{{ old('category', $newsItem->category ?? 'Akademik') }}" required maxlength="100"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="published_date" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Tanggal Terbit</label>
        <input id="published_date" name="published_date" type="date" value="{{ old('published_date', isset($newsItem->published_date) ? $newsItem->published_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="status" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Status</label>
        <select id="status" name="status" required class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            <option value="published" @selected(old('status', $newsItem->status ?? 'published') === 'published')>Published</option>
            <option value="draft" @selected(old('status', $newsItem->status ?? 'published') === 'draft')>Draft</option>
        </select>
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="image" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Gambar {{ $editing ? '(opsional)' : '' }}</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
        <p class="font-body text-body-sm text-slate">Format JPG/PNG, maksimal 2 MB.</p>
        @if ($editing && $newsItem->image_path)
            <p class="font-body text-body-sm text-slate">Gambar saat ini: <span class="font-mono text-mono-sm">{{ $newsItem->image_path }}</span></p>
        @endif
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="excerpt" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Ringkasan</label>
        <textarea id="excerpt" name="excerpt" rows="2" maxlength="500"
                  class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('excerpt', $newsItem->excerpt ?? '') }}</textarea>
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="content" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Konten (HTML)</label>
        <textarea id="content" name="content" rows="12" required
                  class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('content', $newsItem->content ?? '') }}</textarea>
    </div>
</div>
