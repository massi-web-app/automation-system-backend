<?php

namespace Modules\Product\DTOs;


use Modules\Core\DTOs\AbstractDTO;

class ProductPlacementOfGoodsDTO extends AbstractDTO
{
    public function __construct(public readonly int $product_id, public readonly int $product_batch_id,
                                public readonly ?int $serial_item_index = null)
    {

    }


}
