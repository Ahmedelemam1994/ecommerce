<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize()
    {
        return true; // تأكد أن المستخدم مصرح له
    }

    public function rules()
    {
        return [
            'site_name' => 'required|string|max:255',
            'logo_light' => 'nullable|image|mimes:jpg,png,jpeg,svg|max:2048',
            'logo_dark' => 'nullable|image|mimes:jpg,png,jpeg,svg|max:2048',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address_1' => 'nullable|string|max:255',
            'address_2' => 'nullable|string|max:255',
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'map_embed' => 'nullable|string',
        ];
    }
}
