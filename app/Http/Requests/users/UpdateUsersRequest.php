<?php

namespace App\Http\Requests\users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUsersRequest extends FormRequest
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
            'phone' => ['required', 'numeric', Rule::unique('users', 'phone')->ignore($this->phone,'phone')],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->email,'email')],
            'status' =>  'nullable|in:0,1',
            'password' =>['required','min:8'],
            'expire_date' =>['nullable','date','date_format:Y-m-d'],
            'userRole' => ['required', 'array'],
            'userRole.*.*' => ['required', 'boolean']

        ];
    }
}
