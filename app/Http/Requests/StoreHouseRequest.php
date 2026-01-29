<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHouseRequest extends FormRequest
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
            'storage_name' => [
                'required',
                'max:50',
                'unique:store_houses,name',
            ],
            'storage_type_id' => [
                'required',
            ],
            'storage_row' => [
                'required',
                'min:1'
            ],
            'storage_col' => [
                'required',
                'min:1'
            ]
        ];
    }
}
