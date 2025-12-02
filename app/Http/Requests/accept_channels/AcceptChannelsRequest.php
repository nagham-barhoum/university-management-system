<?php

namespace App\Http\Requests\accept_channels;

use App\Services\AcceptChannelService;
use Illuminate\Foundation\Http\FormRequest;

class AcceptChannelsRequest extends FormRequest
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
            AcceptChannelService::class
        )->rules($this->user);
    }
}
