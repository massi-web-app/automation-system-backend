<?php

namespace Modules\Requisition\Contracts\ActionType;

use Modules\Requisition\DTOs\ApplyActionDTO;

interface ActionProcess
{
     public function validate(ApplyActionDTO $data): void;
     public function execute(ApplyActionDTO $data): void;
}
