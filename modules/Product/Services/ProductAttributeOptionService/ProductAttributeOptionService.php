<?php

namespace Modules\Product\Services\ProductAttributeOptionService;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Modules\Product\Repositories\ProductAttributeOptionRepository;

class ProductAttributeOptionService
{

    public function __construct(protected ProductAttributeOptionRepository $productAttributeOptionRepository)
    {

    }

    public function storeNewOption(array $data): array
    {
        $insertData = [];
        $timestamp = now();

        foreach ($data['name'] as $name) {
            $insertData[] = [
                'name' => $name,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        $this->productAttributeOptionRepository->insert($insertData);

        return $this->productAttributeOptionRepository->whereIn('name', $data['name'])->get()->toArray();
    }

    public function searchOption(string $value=null): Collection
    {
        if (empty($value)) {
            return $this->productAttributeOptionRepository->get();
        }
        return $this->productAttributeOptionRepository->where('name', 'like', '%' . $value . '%')->get();
    }


}
