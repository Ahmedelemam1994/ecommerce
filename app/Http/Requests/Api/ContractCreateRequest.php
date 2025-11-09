<?php

namespace Tasawk\Adv\Requests\Api;

use App\Rules\KSAPhoneRule;
use Tasawk\Utilities\FormatRules;
use Illuminate\Foundation\Http\FormRequest;
use Astrotomic\Translatable\Validation\RuleFactory;

class ContractCreateRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function attributes() {
        return RuleFactory::make([
            "full_name" => __("Full Name"),
            "id_number" => __('Id Number'),
            "mobile" => __('Mobile'),
            "attachments" => __('Attachments'),
        ]);
    }


  

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() {
        $rules = [
            "full_name" => "required",
            "id_number" => "required|numeric",
            'mobile' => ['required', 'regex:~\+?((00)?966)?0?5\d{8}~'],
            "attachments" => request()->isMethod('put') ? 'array|nullable' : 'array|required',
        ];
        return FormatRules::build($rules);
    }
}
