@include('admin.partials.errors')

@php
    $editing = $facilityItem !== null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-4">
    <div class="flex flex-col gap-space-1">
        <label for="name" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Nama Fasilitas</label>
        <input id="name" name="name" type="text" value="{{ old('name', $facilityItem->name ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="location" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Lokasi</label>
        <input id="location" name="location" type="text" value="{{ old('location', $facilityItem->location ?? '') }}" maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="description" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Deskripsi</label>
        <textarea id="description" name="description" rows="4" required
                  class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('description', $facilityItem->description ?? '') }}</textarea>
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="image" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Gambar {{ $editing ? '(opsional)' : '' }}</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
        <p class="font-body text-body-sm text-slate">Format JPG/PNG, maksimal 2 MB.</p>
    </div>
</div>
