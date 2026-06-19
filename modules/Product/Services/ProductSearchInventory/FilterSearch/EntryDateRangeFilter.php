<?php

namespace Modules\Product\Services\ProductSearchInventory\FilterSearch;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Modules\Product\Contracts\Search\SearchFilterInterface;

class EntryDateRangeFilter implements SearchFilterInterface
{

    public function apply(Builder $query, Request $request): Builder
    {
        $query->withWhereHas('batches', function ($batchQuery) use ($request) {

            $batchQuery->when(
                $request->filled('date_from'),
                fn($q) =>   $q->where('entry_date', '>=', $request->input('date_from'))
            );

            $batchQuery->when(
                $request->filled('date_to'),
                fn($q) =>   $q->where('entry_date', '<=', $request->input('date_to'))
            );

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

        return $query;
    }

    public function handles(): array
    {
        return ['date_from', 'date_to'];
    }
}
