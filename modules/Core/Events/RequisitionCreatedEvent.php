<?php

namespace Modules\Core\Events;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;

class RequisitionCreatedEvent
{
    use Dispatchable;

    public function __construct(
        public Model $requisition
    ) {}
}
