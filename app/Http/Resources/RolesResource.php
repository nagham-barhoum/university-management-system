<?php
namespace App\Http\Resources;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RolesResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'can_add_user' => $this->can_add_user ? 'true' : 'false',
            'can_delete_user'=>$this->can_delete_user ? 'true' : 'false',
           
        ];
    }
}
