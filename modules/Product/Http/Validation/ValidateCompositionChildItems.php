<?php

namespace Modules\Product\Http\Validation;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Validation\Validator;
use Modules\Product\Repositories\ProductCompositionRepository;

class ValidateCompositionChildItems
{
    private Collection $items;

    public function __construct(
        protected ProductCompositionRepository $repository,
        array $items
    ) {
        $this->items = collect($items);
    }

    public function __invoke(Validator $validator)
    {
        $existsCompositions = $this->fetchExistsCompositions();

        $diff = $this->inputItems()
            ->intersectAssoc($existsCompositions);


        if ($diff->isEmpty()) return;

        foreach ($diff as $indexId => $productId) {
            $validator->errors()->add(
                "index.$indexId",
                $this->getMessage($indexId, $productId)
            );
        }
    }

    private function inputItems(): Collection
    {
        return $this->items->pluck('child_product_id', 'child_index_id');
    }

    private function fetchExistsCompositions(): Collection
    {
        return $this->repository->orWhereProductAndIndexIn($this->items->toArray())
            ->assemble()
            ->get(['child_index_id', 'child_product_id'])
            ->pluck('child_product_id', 'child_index_id');
    }

    private function getMessage($indexId, $productId)
    {
        return trans(
            'products::validation.composition_already_exist',
            ['index_id' => $indexId, 'product_id' => $productId]
        );
    }
}
