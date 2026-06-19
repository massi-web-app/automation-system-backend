<?php

namespace Modules\Product\Filters;

class ProductCategoryFilter extends QueryFilter
{
     public function __construct(array $filters)
     {
          $mapper = new FilterMapper([]);

          parent::__construct($filters, $mapper);
     }

     public function title($value): void
     {
          $this->builder->whereLike('title', "%$value%")
               ->orWhereHas('children', function ($q) use ($value) {
                    $q->whereLike('title', "%$value%");
               });
     }

     public function limit($value): void
     {
          $this->builder->limit($value);
     }
}
