<?php

namespace Modules\Requisition\Filters;

use Illuminate\Database\Eloquent\Builder;

class RequisitionStepActionFilter
{

     protected array $filterMap = [
          'template_id' => 'filterTemplate',
          'step_id' => 'filterStep'
     ];

     public function apply(Builder $query, array $data): Builder
     {
          collect($data)
               ->filter(fn($value, $param) => isset($this->filterMap[$param]))
               ->each(function ($value, $param) use (&$query) {
                    $method = $this->filterMap[$param];
                    if (method_exists($this, $method)) {
                         $this->{$method}($query, $value);
                    }
               });
          return $query;
     }

     public function filterTemplate(Builder $query, $value): void
     {
          $query->where('requisition_template_id', $value);
     }

     public function filterStep(Builder $query, $value): void
     {
          $query->where('requisition_step_id', $value);
     }
}
