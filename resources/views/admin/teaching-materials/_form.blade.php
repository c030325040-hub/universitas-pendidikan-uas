@include('admin.partials.errors')

@php
    $editing = $material !== null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-4">
    <div class="flex flex-col gap-space-1">
        <label for="course_code" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Kode MK</label>
        <input id="course_code" name="course_code" type="text" value="{{ old('course_code', $material->course_code ?? '') }}" required maxlength="20"
               class="w-full px-space-3 py-space-2 font-mono text-mono-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="course_name" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Nama Mata Kuliah</label>
        <input id="course_name" name="course_name" type="text" value="{{ old('course_name', $material->course_name ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="level" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Jenjang</label>
        <select id="level" name="level" required class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            @foreach (['S1', 'D3', 'S2', 'S3'] as $option)
                <option value="{{ $option }}" @selected(old('level', $material->level ?? 'S1') === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="semester" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Semester</label>
        <input id="semester" name="semester" type="number" min="1" max="8" value="{{ old('semester', $material->semester ?? 1) }}" required
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="lecturer" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Dosen Pengampu</label>
        <input id="lecturer" name="lecturer" type="text" value="{{ old('lecturer', $material->lecturer ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="file" class="font-label text-label-sm uppercase tracking-wider text-charcoal">
            File PDF {{ $editing ? '(opsional, biarkan kosong jika tidak diganti)' : '' }}
        </label>
        <input id="file" name="file" type="file" accept="application/pdf,.pdf" @if (!$editing) required @endif
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
        @if ($editing && $material->file_path)
            <p class="font-body text-body-sm text-slate">File saat ini: <span class="font-mono text-mono-sm">{{ $material->file_path }}</span></p>
        @endif
        <p class="font-body text-body-sm text-slate">Format PDF, maksimal 10 MB.</p>
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="status" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Status</label>
        <select id="status" name="status" required class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            <option value="published" @selected(old('status', $material->status ?? 'published') === 'published')>Published</option>
            <option value="draft" @selected(old('status', $material->status ?? 'published') === 'draft')>Draft</option>
        </select>
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="description" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
                  class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('description', $material->description ?? '') }}</textarea>
    </div>
</div>
