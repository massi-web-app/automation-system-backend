<?php

namespace Modules\Requisition\Filters;

use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Builder;

class RequisitionActionFilter
{

     protected array $filterMap = [];

     public function __construct(
          protected RequisitionStepActionFilter $stepActionFilter,
     ) {}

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

          $stepActionFilterData = Arr::only($data, ['template_id', 'step_id']);


          if (!empty($stepActionFilterData)) {
               $query->whereHas('stepActions', function (Builder $query) use ($stepActionFilterData) {
                    $this->stepActionFilter->apply($query, $stepActionFilterData);
               });
          }

          return $query;
     }
}
