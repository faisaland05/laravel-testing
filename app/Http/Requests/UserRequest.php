<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
        $id = 0;
        if ($this->route('user')) {
            $id = $this->route('user');
        } elseif ($this->route('profile')) {
            $id = $this->route('profile');
        } elseif ($this->route('users')) {
            $id = $this->route('users');
        }

        $password = $this->isMethod('put') ? 'nullable' : 'required';
        $tableName = (new User)->getTable();

        return [
            
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                "unique:$tableName,email,$id,id",
            ],
            'avatar' => [
                'nullable',
                'image',
                'max:500',
                'mimes:png,jpg,jpeg,webp,avif',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],
            'nid' => [
                'nullable',
                'string',
                'max:12',
            ],
            'role' => [
                'required',
                'integer',
            ],
            'password' => [
                $password,
                'string',
                'min:8',
                'max:12',
            ],
        ];

    }
}
