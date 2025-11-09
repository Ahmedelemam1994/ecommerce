<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        // السماح فقط للمستخدمين المسجلين
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            // لو عندك بيانات إضافية من الفورم، ضيف القواعد هنا
            // مثال: 'address' => 'required|string|max:255'
        ];
    }

    public function messages(): array
    {
        return [
            'authorize' => 'يجب تسجيل الدخول لإتمام الطلب.',
            // رسائل أخرى حسب الحاجة
        ];
    }
}

