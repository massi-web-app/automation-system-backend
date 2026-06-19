<?php

namespace Modules\User\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'token' => $this->createToken('api-token')->plainTextToken,
            'permissions' => PermissionResource::collection($this->getPermissions()),
        ];
    }
}
