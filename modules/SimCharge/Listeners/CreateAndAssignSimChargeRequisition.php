<?php

namespace Modules\SimCharge\Listeners;

use Modules\SimCharge\Events\SimChargeRequested;
use Modules\SimCharge\Services\SimChargeReqService;

class CreateAndAssignSimChargeRequisition
{

     public function __construct(
          private SimChargeReqService $service,
     ) {}

     public function handle(SimChargeRequested $event): void
     {
          $requisitions = $event->data->requisitions;
          $simChargeIds = $event->data->simChargeIds;
          $assignee = $event->data->assignee;


          $this->service->createAndAttach(
               $requisitions,
               $simChargeIds,
               $assignee
          );
     }
}
