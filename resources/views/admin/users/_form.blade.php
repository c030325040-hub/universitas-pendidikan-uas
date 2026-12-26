@include('admin.partials.errors')

@php
    $editing = $userItem !== null;
@endphp

<div class="flex flex-col gap-space-4">
    <div class="flex flex-col gap-space-1">
        <label for="name" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Nama</label>
        <input id="name" name="name" type="text" value="{{ old('name', $userItem->name ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="email" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $userItem->email ?? '') }}" required maxlength="255"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="password" class="font-label text-label-sm uppercase tracking-wider text-charcoal">
            Password {{ $editing ? '(opsional, kosongkan jika tidak diganti)' : '' }}
        </label>
        <input id="password" name="password" type="password" autocomplete="new-password" @if (!$editing) required @endif minlength="8"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
        <p class="font-body text-body-sm text-slate">Minimal 8 karakter.</p>
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="password_confirmation" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Konfirmasi Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @if (!$editing) required @endif minlength="8"
               class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
    </div>

    <div class="flex flex-col gap-space-1">
        <label for="role" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Role</label>
        <select id="role" name="role" required class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            @foreach ($roles as $role)
                <option value="{{ $role }}" @selected(old('role', $currentRole ?? 'editor') === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
    </div>
</div>
