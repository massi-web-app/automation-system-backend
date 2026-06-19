<?php

namespace Modules\Core\Events;

class SetManagerForTheDepartmentEvent
{
    public function __construct(public array $data) {}
}
