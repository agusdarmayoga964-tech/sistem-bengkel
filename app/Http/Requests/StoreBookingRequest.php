<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_name'  => ['required', 'string', 'max:100'],
            'phone'          => ['required', 'string', 'max:20'],
            'plate_number'   => ['required', 'string', 'max:20'],
            'vehicle_brand'  => ['required', 'string', 'max:50'],
            'vehicle_model'  => ['nullable', 'string', 'max:50'],
            'complaint'      => ['required', 'string', 'max:1000'],
        ];
    }
}
