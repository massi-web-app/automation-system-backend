<?php

namespace Modules\User\Actions;

use Illuminate\Support\Facades\DB;
use Modules\User\DTOs\AnalyticsDTO;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Interfaces\Requisition\RequisitionGatewayInterface;
use Modules\Core\Interfaces\SimCharge\SimChargeGatewayInterface;

class AnalyticsAction
{
     public function __construct(
          private SimChargeGatewayInterface $simChargeGateway,
          private RequisitionGatewayInterface $requisitionGateway,
     ) {}

     public function execute(Model $user): AnalyticsDTO
     {
          $simChargeRequests = $this->simChargeGateway->getRequestAnalyticsFor($user->id);

          $requisitions = $this->requisitionGateway->requisitionAnalyticsFor($user->id);

          $flows = $this->requisitionGateway->flowAnalyticsFor($user->id, $user->role_ids);

          return new AnalyticsDTO(
               $simChargeRequests,
               $requisitions,
               $flows
          );
     }
}
