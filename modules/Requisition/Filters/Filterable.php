<?php

namespace Modules\Requisition\Filters;

use Illuminate\Database\Eloquent\Builder;

trait Filterable
{
     public function scopeFilter(Builder $builder, array $filters)
     {
          $filterClass = $this->getFilterClass();

          $filter = new $filterClass($filters);

          return $filter->apply($builder);
     }

     protected function getFilterClass()
     {
          if (! property_exists($this, 'filterClass')) {
               throw new \Exception("Model " . static::class . " must define \$filterClass");
          }

          return $this->filterClass;
     }
}
