<?php

namespace App\Http\Requests\commands;

use Illuminate\Foundation\Http\FormRequest;

class FilterCommandsRequest extends FormRequest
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
        //   'nullable|numeric',
        //    'nullable|date|date_format:Y-m-d',
        //   'integer|between:0,16'
        ];
    }
}
