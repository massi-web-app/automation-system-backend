<?php

namespace Modules\Department\Filters;

use Modules\Department\Filters\Core\QueryFilter;
use Modules\Department\Filters\Core\FilterMapper;

class DepartmentFilter extends QueryFilter
{
     public function __construct(array $filters)
     {
          $mapper = new FilterMapper([]);

          parent::__construct($filters, $mapper);
     }

     public function title($value): void
     {
          $this->builder->whereLike('title', "%$value%");
     }

     public function limit($value): void
     {
          $this->builder->limit($value);
     }
}
