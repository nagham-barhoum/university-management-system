<?php

namespace App\Http\Requests\colleges;

use App\Services\CollegeService;
use Illuminate\Foundation\Http\FormRequest;

class CollegesRequest extends FormRequest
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
        return $this->container->make(
            CollegeService::class
        )->rules($this->user);
    }
}
