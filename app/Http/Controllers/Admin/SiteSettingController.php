<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public const KEYS = [
        'site_name',
        'site_tagline',
        'contact_email',
        'contact_phone',
        'contact_address',
        'footer_copyright',
    ];

    public function edit(): View
    {
        $settings = SiteSetting::values();

        return view('admin.site-settings.edit', compact('settings'));
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        foreach (self::KEYS as $key) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $data[$key] ?? null]
            );
        }

        return redirect()
            ->route('admin.site-settings.edit')
            ->with('success', 'Pengaturan situs berhasil diperbarui.');
    }
}
