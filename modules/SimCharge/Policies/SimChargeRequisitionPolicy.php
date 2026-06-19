<?php

namespace Modules\SimCharge\Policies;

use Modules\User\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\SimCharge\Enums\Permissions\SimChargeReqPermissionEnum;
use Modules\SimCharge\Services\AssignmentService;

class SimChargeRequisitionPolicy
{
     public function __construct(
          protected AssignmentService $assignmentService
     ) {}

     public function view(User $user, Model $chargeReq): bool
     {
          return $chargeReq->isRelatedToUser($user);
     }

     public function report(User $user, int $simChargeId): bool
     {
          return $this->assignmentService->simChargeRelatedToUser($simChargeId, $user->id);
     }

     public function recharge(User $user, string $targetType): bool
     {
          return match ($targetType) {
               'user' => $user->hasPermission(SimChargeReqPermissionEnum::UserTarget),
               'department' => $user->hasPermission(SimChargeReqPermissionEnum::DepartmentTarget),
               default => true,
          };
     }
}
