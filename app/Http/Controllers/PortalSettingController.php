<?php

namespace App\Http\Controllers;

use App\Models\PortalSetting;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalSettingController extends Controller
{
    public function edit(): View
    {
        $setting = PortalSetting::first() ?? new PortalSetting();
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $setting = PortalSetting::first() ?? new PortalSetting();

        $validated = $request->validate([
            'university_name' => ['required', 'string', 'max:150'],
            'university_abbr' => ['required', 'string', 'max:20'],
            'hero_title' => ['required', 'string', 'max:200'],
            'hero_subtitle' => ['required', 'string'],
            'hero_image_file' => ['nullable', 'image', 'max:2048'],
            'rector_name' => ['required', 'string', 'max:150'],
            'rector_position' => ['required', 'string', 'max:150'],
            'rector_greeting' => ['required', 'string'],
            'rector_photo_file' => ['nullable', 'image', 'max:2048'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'address' => ['required', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:150'],
            'footer_description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('hero_image_file')) {
            MediaStorageService::delete($setting->hero_image);
            $validated['hero_image'] = MediaStorageService::store($request->file('hero_image_file'), 'settings');
        }

        if ($request->hasFile('rector_photo_file')) {
            MediaStorageService::delete($setting->rector_photo);
            $validated['rector_photo'] = MediaStorageService::store($request->file('rector_photo_file'), 'settings');
        }

        $setting->fill($validated);
        $setting->save();

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan portal berhasil diperbarui.');
    }
}
