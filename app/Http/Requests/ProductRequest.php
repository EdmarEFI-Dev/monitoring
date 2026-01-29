<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            "store_house_id" => [
                'required'
                ],
            'brand_id'=> [
                'required'
            ],
            'prod_cat_id'=> [
                'required'
            ],
            'prod_name'=> [
                'required',
                Rule::unique('products', 'name')
                ->ignore($this->hide_id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'store_house_id.required'    => 'Please select storage',
            'brand_id.required'   => 'Please select brand',
            'prod_cat_id.required'    => 'Please select product category',
            'prod_name.required' => 'Product Name is required',
            'prod_name.unique'=> 'The Product Name has already been taken.',
        ];
    }
}
