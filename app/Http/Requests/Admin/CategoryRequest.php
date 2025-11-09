<?php

namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    // السماح لجميع المستخدمين المصرح لهم (عادةً admin)
    public function authorize()
    {
        return true;
    }

    // قواعد التحقق
    public function rules()
    {
        // إذا كان التحديث، نجعل قاعدة الـ unique تتجاهل الـ id الحالي
        $categoryId = $this->route('category')?->id ?? null;

        return [
            'title' => 'required|string|max:255|unique:categories,title,' . $categoryId,
        ];
    }

    // رسائل الخطأ المخصصة
    public function messages()
    {
        return [
            'title.required' => 'اسم التصنيف مطلوب.',
            'title.string'   => 'اسم التصنيف يجب أن يكون نصاً.',
            'title.max'      => 'اسم التصنيف لا يمكن أن يزيد عن 255 حرف.',
            'title.unique'   => 'اسم التصنيف موجود بالفعل.',
        ];
    }
}
