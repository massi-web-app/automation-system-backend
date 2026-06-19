<?php

namespace Modules\Product\Contracts\RecipientRepositories;

use Illuminate\Support\Collection;

interface ProductCompositionRepositoryInterface
{
    public function getCompositionHierarchy(int $productId, ?int $serialIndex): array;
    public function getParentProducts(int $productId, ?int $serialIndex): Collection;
    public function getChildProducts(int $productId, ?int $serialIndex): Collection;
}
