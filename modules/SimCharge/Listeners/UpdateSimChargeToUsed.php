<?php

namespace Modules\SimCharge\Listeners;

use Modules\SimCharge\Events\SimChargeRequested;
use Modules\SimCharge\Services\SimChargeService;

class UpdateSimChargeToUsed
{

     public function __construct(
          private SimChargeService $service,
     ) {}

     public function handle(SimChargeRequested $event): void
     {
          $ids = $event->data->simChargeIds;

          $this->service->simChargeUsed($ids);
     }
}
