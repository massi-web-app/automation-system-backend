<?php

namespace Modules\Requisition\Service\AssignmentStrategy\ExactlyUser;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Interfaces\User\UserGatewayInterface;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyApprover;

class ApproverService implements StrategyApprover
{
     public function __construct(private UserGatewayInterface $userGateway) {}

     public function getValidApprovers(): array
     {
          $users = $this->userGateway->getUsersWithColleague();

          return $users->map(
               fn($user) => ['id' => $user->id, 'name' => $user->full_name]
          )->toArray();
     }

     public function getType(): string
     {
          return 'user';
     }

}
