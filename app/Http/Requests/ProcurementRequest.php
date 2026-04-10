<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcurementRequest extends FormRequest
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
            "prod_cat_id"=> [
                'required'
                ],
            "brand_id"=> [
                "required"
            ],
            "product_id"=> [
                "required"
            ],
            "rq_qty"=> [
                "required"
            ],
            // "unit" => [
            //     "nullable",
            //     "in:pcs,pc,meter,box,set"

        ];
    }
    public function messages(): array
    {
        return [
            'prod_cat_id.required'    => 'Please select product category',
            'brand_id.required'   => 'Please select brand',
            'product_id.required'    => 'Please select product',
            'rq_qty.required' => 'The Request Qty is required',
        ];
    }
}
