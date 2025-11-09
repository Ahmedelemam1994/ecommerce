<?php

namespace Tasawk\Adv\Requests\Api;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Tasawk\Adv\Models\Attribute;
use Tasawk\Adv\Models\Category;
use Tasawk\Adv\Models\Property;

class AdvCreateRequest extends FormRequest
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

    public function attributes()
    {
        return [
            "category_id" => __('Category'),
            "country_id" => __('Country'),
            "city_id" => __('Zone'),
            "zone_id" => __('City'),
            "address_name" => __('Address name'),
            "lat" => __('Lat'),
            "lng" => __('Lng'),
            "title" => __('Title'),
            "type" => __('Type'),
            "price" => __('Price'),
            "images" => __('Image'),
            "description" => __('Description'),
            "properties.*.id" => __('Properties'),
            "properties.*.value" => __('Values'),
            "properties.*.property_value_id" => __('Properties values'),
            "attributes.*" => __('Attributes'),
            "attachments.*" => __("Attachments"),
            "district" => __('District'),
            "rental_term" => __("Renatal Term")
        ];
    }

    public function messages()
    {
        return [
            "attachments.max" => __("Can't upload more than 20 attachments"),
            "rental_term.required_if" => __("Rental term is required if type is rent")
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        // dd("asdasd");
        $attributes = [];
        $properties = [];
        if (request()->category_id) {
            $properties = Property::whereHas('categories', function ($q) {
                $q->where('category_id', request()->category_id);
            })->pluck('id');
            $attributes = Attribute::whereHas('categories', function ($q) {
                $q->where('category_id', request()->category_id);
            })->pluck('id');
        }
        $return = [
            'category_id' =>  ['required', Rule::exists("adv::categories", "id")],
            'country_id' =>  ['required', Rule::exists("locations_countries", "id")],
            'city_id' => ['required', Rule::exists("locations_cities", "id")->where(fn ($query) => $query->where([['status', 1], ['country_id', $this->country_id]]))],
            'zone_id' => ['required', Rule::exists("locations_zones", "id")->where(fn ($query) => $query->where([['status', 1], ['city_id', $this->city_id]]))],
            // 'city_id' =>  ['required', Rule::exists("locations_cities", "id")],
            // 'zone_id' =>  ['required', Rule::exists("locations_zones", "id")],
            'district' => 'required',
            'address' => [
                'required'
                // ,
                // function (string $attribute, mixed $value, Closure $fail) {
                //     if ($value) {
                //         // dd(gettype($value));
                //         if (gettype($value) == 'string')
                //             $value = json_decode($value);
                //         foreach ($value as $key => $val) {
                //             if (!in_array($key, ['lat', 'lng', 'address_name'])) {
                //                 $fail(__("The address format is invalid"));
                //             }
                //         }
                //     }
                // },
            ],
            // 'address_name' => 'required',
            // 'lat' => 'required',
            // 'lng' => 'required',
            'title' => 'required',
            'type' => ['required', Rule::in(['sell', 'rent'])],
            'rental_term' => 'required_if:type,rent',
            'price' => 'required|numeric',
            'attachments.*' => 'required|file|mimetypes:image/*,video/*|max:2000',
            'attachments' => 'required|array|max:20',
            'description' => 'required',
            'properties.*.id' => [
                'distinct',
                'required', Rule::exists("adv::properties", "id"),
                Rule::in($properties),
            ],
            'properties.*.value' => 'required_without:properties.*.property_value_id',
            'properties.*.property_value_id' => ['required_without:properties.*.value', Rule::exists("adv::properties_values", "id")],
            'attributes.*' => [
                'distinct',
                Rule::exists("adv::attributes", "id"),
                Rule::in($attributes),
            ]
        ];
        return $return;
    }
}
