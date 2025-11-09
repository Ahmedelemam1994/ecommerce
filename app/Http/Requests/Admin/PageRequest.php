<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PageRequest extends FormRequest
{
    public function authorize()
    {
        return true; // تأكد أن المستخدم مصرح له
    }

    public function rules()
    {
        return [
            'image' => 'nullable|image|mimes:jpg,png,jpeg,svg|max:2048',
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:255|unique:pages,type,' . $this->page?->id,
            'content' => 'required|string',
            'status' => 'nullable|boolean',
        ];
    }
}
