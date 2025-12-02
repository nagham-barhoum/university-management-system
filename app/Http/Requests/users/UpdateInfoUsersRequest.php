<?php

namespace App\Http\Requests\users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInfoUsersRequest extends FormRequest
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
            'name'   =>  'required|string|max:255',
            'phone' => ['required', 'numeric',Rule::unique('users', 'phone')->ignore($this->phone,'phone')],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->email,'email')],
        ];
    }
}
