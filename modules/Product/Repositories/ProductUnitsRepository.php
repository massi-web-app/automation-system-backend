<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\ProductUnit;

class ProductUnitsRepository extends AbstractRepository
{
    public function __construct(ProductUnit $productUnit)
    {
        parent::__construct($productUnit);
    }

}
