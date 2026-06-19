<?php

namespace Modules\Requisition\Policies;

use Modules\User\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;


class RequisitionFlowPolicy
{

     public function __construct(
          private RequisitionFlowService $flowService,
     ) {}

     public function uploadFile(User $user, int $flowId): bool
     {
          $isFlowValid = $this->flowService->isFlowForUser($flowId, $user->id, $user->role_ids);

          return $isFlowValid;
     }

     public function decision(User $user, Model $flow)
     {
          $roleIds = $user->role_ids;

          if ($flow->isUserDecider()) {
               return $flow->decider_id === $user->id;
          }

          return in_array($flow->decider_id, $roleIds);
     }
}
