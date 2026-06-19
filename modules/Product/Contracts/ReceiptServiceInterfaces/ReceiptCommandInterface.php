<?php

namespace Modules\Product\Contracts\ReceiptServiceInterfaces;

interface ReceiptCommandInterface
{
    public function execute(): mixed;
}
