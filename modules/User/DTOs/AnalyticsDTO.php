<?php

namespace Modules\User\DTOs;

use Illuminate\Support\Collection;
use Modules\Core\DTOs\AbstractDTO;
use Modules\Core\DTOs\SimChargeRequestAnalyticsDTO;

class AnalyticsDTO extends AbstractDTO
{

     public function __construct(
          public readonly SimChargeRequestAnalyticsDTO $simChargeRequestDto,
          public readonly Collection $requisitions,
          public readonly Collection $flows,
     ) {}
}
