<?php

namespace App\Http\Resources;

use App\Enums\CommandsEnums;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommandBaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $return_array = [
        
        ];
        return $return_array;

    }
}
