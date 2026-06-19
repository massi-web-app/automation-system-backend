<?php

namespace Modules\SimCharge\Events;

use Modules\SimCharge\DTOs\SimChargeRequestDTO;

class SimChargeRequested
{
     public function __construct(
          public SimChargeRequestDTO $data,
     ) {}
}
