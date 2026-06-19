<?php

namespace Modules\Product\Contracts\ReceiptServiceInterfaces;

use Modules\Product\TransformerData\ReceiptData\ReceiptItemDTO;

interface ItemCollectionStrategyInterface
{
    public function collect(ReceiptItemDTO $itemDTO);
}
