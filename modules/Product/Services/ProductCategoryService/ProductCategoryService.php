<?php

namespace Modules\Product\Services\ProductCategoryService;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\ProductCategory;
use Modules\Product\Repositories\ProductCategoryRepository;

class ProductCategoryService
{

    public function __construct(protected ProductCategoryRepository $productCategoryRepository) {}


    public function list(array $filters): Collection
    {
        return $this->productCategoryRepository
            ->filter($filters)
            ->parentWithChild()
            ->get();
    }

    public function store(array $data): Model
    {
        return $this->productCategoryRepository->create($data);
    }

    public function update(ProductCategory $productCategory, array $dataValidated): Model
    {
        return $this->productCategoryRepository->update($productCategory, $dataValidated);
    }

    public function findWithSerialAttributeAndOptions($id): Model
    {
        return $this->productCategoryRepository
            ->with(
                [
                    'serialAttributes.selectedOptions',
                    'generalAttributes.selectedOptions',
                    'serialAttributes.inputType',
                    'generalAttributes.inputType',
                ]
            )
            ->findOrFail($id);
    }
}
