<?php

namespace Modules\Core\DTOs;

use Illuminate\Support\Collection;
use Modules\Core\DTOs\AbstractDTO;
use Illuminate\Database\Eloquent\Model;

class SimChargeRequestAnalyticsDTO extends AbstractDTO
{

     public function __construct(
          public readonly Collection $myRequests,
          public readonly Model $myReceive,
     ) {}
}
