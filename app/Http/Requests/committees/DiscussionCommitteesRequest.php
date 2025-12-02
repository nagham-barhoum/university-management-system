<?php

namespace App\Http\Requests\committees;

use App\Services\DiscussionCommitteesService;
use Illuminate\Foundation\Http\FormRequest;

class DiscussionCommitteesRequest extends FormRequest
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
            DiscussionCommitteesService::class
        )->rules($this->user);
    }
}
