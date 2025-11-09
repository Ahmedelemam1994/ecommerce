<?php

namespace Tasawk\Adv\Requests\Api;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Tasawk\Adv\Models\Attribute;
use Tasawk\Adv\Models\Category;
use Tasawk\Adv\Models\Property;

class AdvUpdateRequest extends FormRequest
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
            "city_id" => __('City'),
            "district_id" => __('District'),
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
        $attributes = [];
        $properties = [];
        // if (request()->category_id) {
        //     $properties = Category::find(request()->category_id)->first()->properties()->pluck('property_id');
        //     $attributes = Category::find(request()->category_id)->first()->attributes()->pluck('attribute_id');
        // }
        if (request()->category_id) {
            $properties = Property::whereHas('categories', function ($q) {
                $q->where('category_id', request()->category_id);
            })->pluck('id');
            $attributes = Attribute::whereHas('categories', function ($q) {
                $q->where('category_id', request()->category_id);
            })->pluck('id');
        }

        $return = [
            'category_id' =>  [Rule::exists("adv::categories", "id")],
            'country_id' =>  [Rule::exists("locations_countries", "id")],
            'city_id' =>  [Rule::exists("locations_cities", "id")],
            'district_id' =>  [Rule::exists("locations_zones", "id")],
            // 'address' => [
            //     'json',
            //     function (string $attribute, mixed $value, Closure $fail) {
            //         if (json_decode($value)) {
            //             foreach (json_decode($value) as $key => $val) {
            //                 if (!in_array($key, ['lat', 'lng', 'address_name'])) {
            //                     $fail(__("The address format is invalid"));
            //                 }
            //             }
            //         }
            //     },
            // ],
            // 'address_name' => 'required',
            // 'lat' => 'required',
            // 'lng' => 'required',
            // 'title' => 'required',
            'type' => [Rule::in(['sell', 'rent'])],
            'rental_term' => 'required_if:type,rent',
            'price' => 'numeric',
            'attachments.*' => 'required|file|mimetypes:image/*,video/*|max:2000',
            // 'attachments' => 'max:20',
            'attachments' => 'array|max:20',
            // 'description' => 'required',
            'properties.*.id' => ['distinct', Rule::exists("adv::properties", "id"), Rule::in($properties)],
            'properties.*.value' => 'required_without:properties.*.property_value_id',
            'properties.*.property_value_id' => ['required_without:properties.*.value', Rule::exists("adv::properties_values", "id")],
            'attributes.*' => ['distinct', Rule::exists("adv::attributes", "id"), Rule::in($attributes)]
        ];
        return $return;
    }
}
