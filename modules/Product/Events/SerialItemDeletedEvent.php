<?php

namespace Modules\Product\Events;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Modules\Product\DTOs\ProductQuantityChangeDTO;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

class SerialItemDeletedEvent implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(
        public ProductQuantityChangeDTO $data
    ) {}
}
