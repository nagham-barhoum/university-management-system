<?php

namespace App\Http\Resources;

use App\Enums\CommandsEnums;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

use function PHPUnit\Framework\isEmpty;

class StudentWithCommandResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'second_name' => $this->second_name,
            'third_name' => $this->third_name,
            'fourth_name' => $this->fourth_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'country' => $this->country,
            'nationality' => $this->nationality,
             'college' => new CollegesResource($this->college),
            'department' => new DepartmentsResource($this->department),
            'acceptance_channel' => new AcceptChannelsResource($this->acceptance_channel),
           

        ];
    }
}
