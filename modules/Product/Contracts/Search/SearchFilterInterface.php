<?php

namespace Modules\Product\Contracts\Search;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

interface SearchFilterInterface
{

    public function apply(Builder $query, Request $request): Builder;

    public function handles(): array;
}
