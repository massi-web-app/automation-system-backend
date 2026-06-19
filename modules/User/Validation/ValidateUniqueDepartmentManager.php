<?php

namespace Modules\User\Validation;

use Illuminate\Support\Arr;
use Modules\User\Services\UserService;
use Illuminate\Contracts\Validation\Validator;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;

class ValidateUniqueDepartmentManager
{

    public function __construct(
        protected ?string $managerId,
        protected ?string $departmentId,
        protected ?string $currentUserId = null,
        protected RolePermissionGatewayInterface $rolePermissionGateway,
        protected UserService $userService
    ) {}

    public function __invoke(Validator $validator)
    {
        if ($this->hasInvalidParams()) return;

        $userIds = $this->rolePermissionGateway->getUserIdsByDepartment($this->departmentId);


        if (!is_null($this->currentUserId)) {
            $userIds = Arr::reject($userIds, fn($value) => $value == $this->currentUserId);
        }

        if ($this->userService->existsDepartmentMangerForUsers($userIds)) {
            $validator->errors()->add(self::getKey(), self::getMessage());
        }
    }

    private function hasInvalidParams(): bool
    {
        return is_null($this->departmentId) || $this->managerId;
    }

    private static function getKey(): string
    {
        return "manager_id";
    }

    private static function getMessage(): string
    {
        return trans("manager_id must be set because a manager already exists for this department");
    }
}
