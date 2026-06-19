<?php

namespace Modules\User\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

class UserWithDepartmentsResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'user' => new UserInfoResource($this),
            'departments' => DepartmentResource::collection($this->whenLoaded('userDepartments')),
            'permissions' => PermissionResource::collection($this->getPermissions())
        ];
    }
}
