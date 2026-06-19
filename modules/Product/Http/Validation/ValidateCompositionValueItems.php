<?php

namespace Modules\Product\Http\Validation;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Validation\Validator;
use Modules\Product\Repositories\ProductAttributeValueRepository;

class ValidateCompositionValueItems
{

    private Collection $items;

    public function __construct(
        protected ProductAttributeValueRepository $repository,
        array $items
    ) {
        $this->items = collect($items);
    }

    public function __invoke(Validator $validator)
    {
        $items = $this->prepareItems();

        $validItems = $this->fetchValidItems($items);

        $diff = $items->diffAssoc($validItems);

        if ($diff->isEmpty()) return;

        foreach ($diff as $indexId => $productId) {
            $validator->errors()->add(
                "index.$indexId",
                $this->getMessage($productId , $indexId)
            );
        }
    }

    private function prepareItems(): Collection
    {
        return $this->items->pluck('child_product_id', 'child_index_id');
    }

    private function fetchValidItems(Collection $items): Collection
    {
        return $this->repository->orWhereProductAndIndexIn($items->toArray())
            ->get()
            ->pluck('product_id', 'serial_item_index');
    }

    private function getMessage($productId, $indexId)
    {
        return trans(
            'products::validation.composition_not_found',
            ['product_id' => $productId, 'index_id' => $indexId]
        );
    }
}
