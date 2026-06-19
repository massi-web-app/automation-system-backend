<?php

namespace Modules\RolePermission\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermissionGroupResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'group' => data_get($this->resource, 'group'),
            'permissions' => PermissionResource::collection(data_get($this->resource, 'permissions')),
        ];
    }
}
