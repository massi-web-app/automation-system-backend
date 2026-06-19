<?php

namespace Modules\Core\Events;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;

class UserDeletedEvent
{
    use Dispatchable;

    public function __construct(
        public int $userId,
        public ?int $colleagueId,
    ) {}
}
