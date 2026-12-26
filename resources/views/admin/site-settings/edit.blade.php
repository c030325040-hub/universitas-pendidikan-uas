@extends('layouts.admin')

@section('title', 'Pengaturan Situs')
@section('heading', 'Pengaturan Situs')

@section('content')
<div class="bg-white border border-silver p-space-6 max-w-3xl">
    <form method="POST" action="{{ route('admin.site-settings.update') }}" class="flex flex-col gap-space-4">
        @csrf
        @method('PUT')
        @include('admin.partials.errors')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-space-4">
            <div class="flex flex-col gap-space-1">
                <label for="site_name" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Nama Situs</label>
                <input id="site_name" name="site_name" type="text" value="{{ old('site_name', $settings['site_name'] ?? '') }}" maxlength="255"
                       class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            </div>

            <div class="flex flex-col gap-space-1">
                <label for="site_tagline" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Tagline</label>
                <input id="site_tagline" name="site_tagline" type="text" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" maxlength="255"
                       class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            </div>

            <div class="flex flex-col gap-space-1">
                <label for="contact_email" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Email Kontak</label>
                <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" maxlength="255"
                       class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            </div>

            <div class="flex flex-col gap-space-1">
                <label for="contact_phone" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Telepon Kontak</label>
                <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" maxlength="50"
                       class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            </div>

            <div class="flex flex-col gap-space-1 md:col-span-2">
                <label for="contact_address" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Alamat Kontak</label>
                <textarea id="contact_address" name="contact_address" rows="3"
                          class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea>
            </div>

            <div class="flex flex-col gap-space-1 md:col-span-2">
                <label for="footer_copyright" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Footer Copyright</label>
                <input id="footer_copyright" name="footer_copyright" type="text" value="{{ old('footer_copyright', $settings['footer_copyright'] ?? '') }}" maxlength="255"
                       class="w-full px-space-3 py-space-2 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
            </div>
        </div>

        <div class="pt-space-2">
            <button type="submit" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
