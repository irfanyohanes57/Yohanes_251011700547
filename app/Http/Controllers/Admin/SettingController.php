<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', ['settings' => Setting::allWithDefaults()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'site_name'     => ['required', 'string', 'max:100'],
            'tagline'       => ['nullable', 'string', 'max:200'],
            'address'       => ['required', 'string', 'max:255'],
            'phone'         => ['required', 'string', 'max:30'],
            'whatsapp'      => ['nullable', 'regex:/^[0-9]{8,16}$/'],
            'email'         => ['required', 'email', 'max:100'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'instagram'     => ['nullable', 'string', 'max:60'],
            'maps_url'      => ['nullable', 'url', 'max:500'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
