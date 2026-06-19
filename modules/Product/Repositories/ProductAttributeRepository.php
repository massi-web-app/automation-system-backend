<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\ProductAttribute;

class ProductAttributeRepository extends AbstractRepository
{
    public function __construct(ProductAttribute $productAttribute)
    {
        parent::__construct($productAttribute);
    }

    public function whereGeneral(): static
    {
        $this->query->where('is_general', true);
        return $this;
    }

    public function whereSerial(): static
    {
        $this->query->where('is_general', false);
        return $this;
    }

    public function whereHasProduct(int $productId): static
    {
        $this->query->whereHas(
            'categories.product',
            fn($query) => $query->whereKey($productId)
        );

        return $this;
    }

    public function withHasCategory(int $categoryId)
    {
        $this->query->withWhereHas(
            'categories',
            fn($query) => $query->whereKey($categoryId)
        );

        return $this;
    }

    public function withHasCategoryAttribute(int $categoryId)
    {
        $this->query->withWhereHas(
            'categoryAttributes',
            fn($query) => $query->where('product_category_id', $categoryId)
        );

        return $this;
    }
}
