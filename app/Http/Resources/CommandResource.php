<?php

namespace App\Http\Resources;

use App\Enums\CommandsEnums;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommandResource extends JsonResource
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

        if ($this->type == CommandsEnums::7->value) {
            $return_array['start_date'] = $this->start_date;
            $return_array['students'] =  StudentWithCommandResource::collection($this->students);
            return $return_array;
        } elseif (in_array($this->type, [

        ])) {

            return $return_array;
        } elseif ($this->type == CommandsEnums::1->value) {

            return $return_array;
        } elseif ($this->type == CommandsEnums::2->value) {

            return $return_array;
        } elseif ($this->type == CommandsEnums::3->value) {
            return $return_array;
        } elseif ($this->type == CommandsEnums::4->value) {
            return $return_array;
        } elseif ($this->type == CommandsEnums::5->value) {
            return array_push($return_array, ['5' => $this->5]);
        } else {
            $return_array['students'] =  6::collection($this->students);
            return $return_array;
        }
    }
}
