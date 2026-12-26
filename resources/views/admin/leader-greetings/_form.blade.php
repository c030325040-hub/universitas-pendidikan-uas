@include('admin.partials.errors')

@php
    $editing = $greeting !== null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-4">
    <div class="flex flex-col gap-space-1">
        <label for="name" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Nama Pimpinan</label>
        <input id="name" name="name" type="text" value="{{ old('name', $greeting->name ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="position" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Jabatan</label>
        <input id="position" name="position" type="text" value="{{ old('position', $greeting->position ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="photo" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Foto {{ $editing ? '(opsional)' : '' }}</label>
        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png" @if (!$editing) required @endif
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
        <p class="font-body text-body-sm text-slate">Format JPG/PNG, maksimal 2 MB.</p>
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="greeting_text" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Teks Sambutan</label>
        <textarea id="greeting_text" name="greeting_text" rows="6" required
                  class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('greeting_text', $greeting->greeting_text ?? '') }}</textarea>
    </div>
</div>
