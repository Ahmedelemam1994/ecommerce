<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
            
        if (!$setting) {
            $setting = new Setting([
                'site_name' => '',
                'phone' => '',
                'email' => '',
                'address_1' => '',
                'address_2' => '',
                'facebook' => '',
                'twitter' => '',
                'instagram' => '',
                'linkedin' => '',
                'map_embed' => '',
            ]);
        }
        return view('admin.settings.index', compact('setting'));
    }

    public function update(SettingRequest $request)
    {
        $setting = Setting::firstOrCreate([]);

        $data = $request->validated();
        $setting->update($data);

        // رفع الصور باستخدام MediaLibrary
        if ($request->hasFile('logo_light')) {
            $setting->clearMediaCollection('logo_light');
            $setting->addMediaFromRequest('logo_light')->toMediaCollection('logo_light');
        }

        if ($request->hasFile('logo_dark')) {
            $setting->clearMediaCollection('logo_dark');
            $setting->addMediaFromRequest('logo_dark')->toMediaCollection('logo_dark');
        }

        return redirect()->back()->with('success', 'تم تحديث الإعدادات بنجاح ✅');
    }

}
