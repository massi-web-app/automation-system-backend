<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\ProductBatch;

class ProductBatchesRepository extends AbstractRepository
{
    public function __construct(ProductBatch $productBatch)
    {
        parent::__construct($productBatch);
    }

    public function whereKey(int $id)
    {
        $this->query->whereKey($id);

        return $this;
    }
}
