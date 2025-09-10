<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListingRequest extends FormRequest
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
            'psu_id' => [
                'required'
            ],
            'psu_number' => [
                'required'
            ],
            'interviewer_id' => [
                'nullable'
            ],
            'household_number' => [
                'nullable'
            ],
            'hhh_name' => [
                'nullable'
            ],
            'hhh_father_husband' => [
                'nullable'
            ],
            'hhh_mother' => [
                'nullable'
            ],
            'hhh_gender' => [
                'nullable'
            ],
            'hhh_age' => [
                'nullable'
            ],
            'hhh_occupation' => [
                'nullable'
            ],
            'hh_address' => [
                'nullable'
            ],
            'hh_phone' => [
                'nullable'
            ],
            'hh_members' => [
                'nullable'
            ],
            'hh_elderly_live' => [
                'nullable'
            ],
            'number_of_hh_elderly' => [
                'nullable'
            ],
            'hh_elderly_name' => [ 
                'nullable'
            ],
            'hh_elderly_age' => [
                'nullable'
            ],
            'comments' => [
                'nullable'
            ],
        ];
    }
}
