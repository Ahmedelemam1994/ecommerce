<?php

namespace Tasawk\Adv\Requests\Api;
use Tasawk\Adv\Models\Adv;
use Tasawk\Banks\Model\Banking;
use Tasawk\Utilities\FormatRules;
use Illuminate\Foundation\Http\FormRequest;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Validation\Rule;

class TransferCreateRequest extends FormRequest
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
            "transfer_amount" => __("Transfer Amount"),
            "adv_id" => __('Advertisements'),
            // "banking_id" => __('Banks'),
            "bank" => __('bank'),
            "account_number" => __('Account Number'),
            "account_name" => __('Account Name'),
            "transfer_receipt" => __('Transfer Receipt'),
            "transfer_date" => __('Transfer Date')
        ]);
    }


  

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() {
        $rules = [
            "transfer_amount" => "required|numeric|min:0",
            "adv_id" => ['required', Rule::exists("advs", "id")],
            // "banking_id" => ['required', Rule::exists("banking", "id")],
            "bank" => "required",
            "account_number" => "required|numeric",
            "account_name" => "required",
            "transfer_receipt" => request()->isMethod('put') ? 'nullable' : 'required',
            "transfer_date" => "required|date"
        ];
        return FormatRules::build($rules);
    }
}
