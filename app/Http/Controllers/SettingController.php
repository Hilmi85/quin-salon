<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public const KEYS = [
        'site_name',
        'contact_name',
        'whatsapp_number',
        'email',
        'address',
        'maps_url',
        'opening_hours',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
        'hero_title',
        'hero_subtitle',
        'about_text',
        'whatsapp_item_template',
        'whatsapp_bundle_template',
        'whatsapp_general_template',
    ];

    public function edit(): View
    {
        $settings = Setting::allValues();

        return view('admin.setting.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['nullable', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'maps_url' => ['nullable', 'url:http,https', 'max:2048'],
            'opening_hours' => ['nullable', 'string', 'max:500'],
            'instagram_url' => ['nullable', 'url:http,https', 'max:255'],
            'facebook_url' => ['nullable', 'url:http,https', 'max:255'],
            'tiktok_url' => ['nullable', 'url:http,https', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'about_text' => ['nullable', 'string', 'max:2000'],
            'whatsapp_item_template' => ['nullable', 'string', 'max:2000'],
            'whatsapp_bundle_template' => ['nullable', 'string', 'max:2000'],
            'whatsapp_general_template' => ['nullable', 'string', 'max:1000'],
        ]);

        foreach (self::KEYS as $key) {
            // Hanya perbarui key yang dikirim pada request agar update parsial
            // tidak mengosongkan pengaturan lain yang tidak disertakan.
            if (! array_key_exists($key, $validated)) {
                continue;
            }

            $value = $validated[$key];

            if (is_string($value)) {
                $value = trim($value);
                $value = $value === '' ? null : $value;
            }

            Setting::set($key, $value);
        }

        Setting::flushCache();

        return redirect()->route('settings.edit')->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
