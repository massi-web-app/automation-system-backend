<?php

namespace Modules\User\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;


class DepartmentRoleResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'id' => $this->id,

            $this->resolveUser(),
            $this->resolveDepartment(),
            $this->resolveRole(),
            $this->resolveManager(),

            'is_main_department' => $this->is_main_department,
        ];
    }

    private function resolveUser()
    {
        return $this->mergeWhen(
            $this->relationLoaded('user'),
            ['user' => new UserOnlySystemResource($this->user)],
            ['user_id' => $this->user_id]
        );
    }

    private function resolveDepartment()
    {
        return $this->mergeWhen(
            $this->relationLoaded('department'),
            ['department' => new DepartmentResource($this->department)],
            ['department_id' => $this->department_id]
        );
    }

    private function resolveRole()
    {
        return $this->mergeWhen(
            $this->relationLoaded('role'),
            ['role' => new RoleResource($this->role)],
            ['role_id' => $this->role_id]
        );
    }

    private function resolveManager()
    {
        return $this->mergeWhen(
            $this->relationLoaded('manager'),
            ['manager' => new UserOnlySystemResource($this->manager)],
            ['manager_id' => $this->manager_id]
        );
    }
}
