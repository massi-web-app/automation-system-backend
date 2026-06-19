<?php

namespace Modules\Product\Services\ProductSearchInventory\Builder;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Modules\Product\Contracts\Search\SearchFilterInterface;

class ProductInventorySearchBuilder
{
    private array $filters = [];
    private Builder $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function addFilter(SearchFilterInterface $filter): self
    {
        $this->filters[] = $filter;
        return $this;
    }

    public function applyFilters(Request $request): Builder
    {
        foreach ($this->filters as $filter) {
            if ($request->anyFilled($filter->handles())) {
                $filter->apply($this->query, $request);
            }
        }

        return $this->query;
    }

    public function getActiveFilters(Request $request): array
    {
        $activeFilters = [];

        foreach ($this->filters as $filter) {
            $handles = $filter->handles();
            foreach ($handles as $param) {
                if ($request->has($param) && !empty($request->get($param))) {
                    $activeFilters[] = [
                        'filter' => class_basename($filter),
                        'parameter' => $param,
                        'value' => $request->get($param)
                    ];
                }
            }
        }

        return $activeFilters;
    }
}
