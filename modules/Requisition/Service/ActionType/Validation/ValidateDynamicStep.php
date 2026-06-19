<?php

namespace Modules\Requisition\Service\ActionType\Validation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;

class ValidateDynamicStep
{

    public function __construct(
        private RolePermissionGatewayInterface $rolePermissionGateway,
    ) {}

    public function validate(Model $step, ?int $userId): void
    {
        if (is_null($userId)) {
            throw ValidationException::withMessages($this->notExistsMessage());
        }

        if ($this->validUserId($step, $userId)) return;

        throw ValidationException::withMessages($this->inValidMessage());
    }

    private function validUserId(Model $step, int $userId): bool
    {
        $validUserIds = $this->rolePermissionGateway
            ->getUserIdsByRole($step->approver_id);

        return in_array($userId, $validUserIds);
    }

    private function notExistsMessage(): array
    {
        return [
            'decider' => 'مرحله بعدی داینامیک بوده و میبایست که تصمیم گیرنده آن را مشخص کنید'
        ];
    }

    private function inValidMessage(): array
    {
        return [
            'decider' => 'تصمیم گیرنده انتخابی برای مرحله بعدی معتبر نیست'
        ];
    }
}
