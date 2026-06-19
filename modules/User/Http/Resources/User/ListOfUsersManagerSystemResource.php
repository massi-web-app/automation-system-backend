<?php

namespace Modules\User\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\User\Http\Resources\Colleague\ColleagueBasicResource;

class ListOfUsersManagerSystemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            $this->merge(new UserBasicResource($this)),
            'role' => $this->when(
                $this->role_id && $this->role_name,
                fn() => [
                    'id' => $this->role_id,
                    'name' => $this->role_name,
                ]
            ),
            'colleague' => new ColleagueBasicResource($this->whenLoaded('colleague')),
        ];
    }
}
