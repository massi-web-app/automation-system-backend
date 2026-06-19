<?php

namespace Modules\Product\Services\ProductSearchInventory\FilterSearch;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Modules\Product\Contracts\Search\SearchFilterInterface;

class CreatedByUserFilter implements SearchFilterInterface
{

    public function apply(Builder $query, Request $request): Builder
    {
        return $query->withWhereHas('batches', function ($batchQuery) use ($request) {
            $batchQuery->where('user_id', $request->created_by);

            $batchQuery->with([
                'user.colleague',
                'units.unit:id,name,symbol',
                'attributeValues' => function ($query) {
                    $query->with([
                        'attribute:id,name,is_selectable,is_general,input_type_id',
                        'attribute.inputType',
                        'selectedOption:id,name'
                    ]);
                    $query->withCount('childComposition');
                    $query->withExists('parentComposition');
                }
            ]);
        });
    }

    public function handles(): array
    {
        return ['created_by'];
    }
}
