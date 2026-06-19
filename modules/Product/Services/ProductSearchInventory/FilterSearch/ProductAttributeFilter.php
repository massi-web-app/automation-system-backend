<?php

namespace Modules\Product\Services\ProductSearchInventory\FilterSearch;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Modules\Product\Contracts\Search\SearchFilterInterface;
use Modules\Product\Services\ProductAttributeValueService\ProductAttributeValueService;

class ProductAttributeFilter implements SearchFilterInterface
{

    public function apply(Builder $query, Request $request): Builder
    {
        $attributes = $request->get('attributes', []);

        $attrValueIds = $this->getAllowedAttributeValueIds($attributes);

        $query->withWhereHas('batches', function ($batchQuery) use ($attrValueIds) {
            $this->applyBatchAttributesFilter($batchQuery, $attrValueIds);
        });

        return $query;
    }

    public function handles(): array
    {
        return ['attributes'];
    }

    private function applyBatchAttributesFilter($batchQuery, array $valueIds)
    {
        $batchQuery->withWhereHas('attributeValues', function ($attributeQuery) use ($valueIds) {
            $attributeQuery->whereIn('id', $valueIds);

            $attributeQuery->with([
                'attribute:id,name,is_selectable,is_general,input_type_id',
                'attribute.inputType',
                'selectedOption:id,name',
            ]);

            $attributeQuery->withCount('childComposition');
            $attributeQuery->withExists('parentComposition');
        });

        $batchQuery->with([
            'user.colleague',
            'units.unit:id,name,symbol',
        ]);
    }

    private function getAllowedAttributeValueIds(array $attributes): array
    {
        $attrValueService = app(ProductAttributeValueService::class);

        $findAttrValues = $attrValueService->getByAttributeAndValue($attributes);

        if ($findAttrValues->isEmpty()) return [];

        return $attrValueService->getRelatedAttributeValuesFor($findAttrValues);
    }
}
