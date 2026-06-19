<?php

namespace Modules\Requisition\Policies;

use Modules\User\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Enums\RequisitionPermissionEnum;
use Modules\Requisition\Contracts\Requisition\RequisitionService;
use Modules\Requisition\Service\RequisitionAccess\RequisitionAccessService;

class RequisitionPolicy
{
     public function __construct(
          private RequisitionService $service,
          private RequisitionAccessService $accessService
     ) {}

     public function viewAny(User $user): bool
     {
          return $user->hasPermission(RequisitionPermissionEnum::Management);
     }

     public function update(User $user, Model $requisition): bool
     {
          return $user->id === $requisition->user_id;
     }

     public function delete(User $user, Model $requisition): bool
     {
          return $user->id === $requisition->user_id;
     }

     public function myInboxDetail(User $user, Model $requisition): bool
     {
          return $requisition->flows->containsDecider($user);
     }

     public function workflow(User $user, Model $requisition): bool
     {
          return $user->id === $requisition->user_id;
     }

     public function viewFlowBack(User $user, Model $requisition): bool
     {
          $activeFlow = $requisition->flows->activeFlow();

          return optional($activeFlow)->isDecidedBy($user) ?? false;
     }

     public function create(User $user): bool
     {
          return $this->accessService->isAccessValidFor($user);
     }

     /**
      * public function viewAny(User $user) {}
      * public function view(User $user, $model) {}
      * public function create(User $user) {}
      * public function update(User $user, $model) {}
      * public function delete(User $user, $model) {}
      * public function restore(User $user, $model) {}
      * public function forceDelete(User $user, $model) {}
      */
}
