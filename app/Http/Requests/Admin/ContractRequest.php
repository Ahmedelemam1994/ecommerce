<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ContractRequest extends FormRequest
{
    public function authorize()
    {
        return true; // غير حسب صلاحياتك
    }

    public function rules()
    {
        return [
            'user_id' => 'nullable|exists:users,id',
            'full_name' => 'required|string|max:255',
            'id_number' => 'required|numeric',
            'mobile' => 'required|string|max:20',
            'notes' => 'nullable|string',
            'status' => 'boolean',
        ];
    }
}
