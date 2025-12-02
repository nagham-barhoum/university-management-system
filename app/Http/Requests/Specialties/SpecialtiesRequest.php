<?php

namespace App\Http\Requests\Specialties;

use App\Models\PublicSpecialty;
use App\Services\PublicSpecialtiesService;
use Illuminate\Foundation\Http\FormRequest;

class SpecialtiesRequest extends FormRequest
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
            PublicSpecialtiesService::class
        )->rules($this->user);
    }
}
