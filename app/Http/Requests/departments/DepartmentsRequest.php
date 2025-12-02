<?php

namespace App\Http\Requests\departments;

use App\Http\Controllers\DepartmentsController;
use App\Services\DepartmentsService;
use Illuminate\Foundation\Http\FormRequest;

class DepartmentsRequest extends FormRequest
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
            DepartmentsService::class
        )->rules($this->user);
    }
}
