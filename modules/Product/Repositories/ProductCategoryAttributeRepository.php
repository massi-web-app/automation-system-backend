<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\ProductCategoryAttribute;

class ProductCategoryAttributeRepository extends AbstractRepository
{
    public function __construct(ProductCategoryAttribute $productCategoryAttribute)
    {
        parent::__construct($productCategoryAttribute);
    }


    public function updateWithQuery(array $data)
    {
        $result = $this->query->update($data);
        $this->newQuery();
        return $result;
    }

    public function whereCategory(int $categoryId)
    {
        $this->query->where('product_category_id', $categoryId);
        return $this;
    }

    public function whereAttribute(int $attributeId)
    {
        $this->query->where('product_attribute_id', $attributeId);
        return $this;
    }
}
