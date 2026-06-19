<?php

namespace Modules\Requisition\DTOs;

use Illuminate\Support\Collection;
use Modules\Core\DTOs\AbstractDTO;
use Modules\Requisition\Models\Requisition;

class MyInboxAnalyticsDTO extends AbstractDTO
{
     public function __construct(
          public readonly Requisition $requisition,
          public readonly Collection $flows,
     ) {}
}
