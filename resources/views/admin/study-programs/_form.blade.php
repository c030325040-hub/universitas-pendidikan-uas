@include('admin.partials.errors')

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-4">
    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="name" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Nama Program Studi</label>
        <input id="name" name="name" type="text" value="{{ old('name', $program->name ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="level" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Jenjang</label>
        <select id="level" name="level" required class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            @foreach (['S1', 'D3', 'S2', 'S3'] as $option)
                <option value="{{ $option }}" @selected(old('level', $program->level ?? 'S1') === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="total_semesters" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Total Semester</label>
        <input id="total_semesters" name="total_semesters" type="number" min="1" max="14" value="{{ old('total_semesters', $program->total_semesters ?? 8) }}" required
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="total_courses" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Total Mata Kuliah</label>
        <input id="total_courses" name="total_courses" type="number" min="1" max="100" value="{{ old('total_courses', $program->total_courses ?? 40) }}" required
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1 md:col-span-2">
        <label for="description" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
                  class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('description', $program->description ?? '') }}</textarea>
    </div>
</div>
