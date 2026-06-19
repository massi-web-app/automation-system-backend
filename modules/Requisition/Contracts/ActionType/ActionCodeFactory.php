<?php

namespace Modules\Requisition\Contracts\ActionType;


interface ActionCodeFactory
{
     public function createCodeService(): ActionProcess;
}
