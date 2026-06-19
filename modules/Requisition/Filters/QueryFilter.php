<?php

namespace Modules\Requisition\Filters;

use Illuminate\Database\Eloquent\Builder;

abstract class QueryFilter
{

     protected Builder $builder;
     protected array $filters = [];
     protected FilterMapper $mapper;
     protected array $relationConditions = [];

     
     public function __construct(array $filters, FilterMapper $mapper)
     {
          $this->filters = $filters;
          $this->mapper = $mapper;
     }

     public function apply(Builder $builder): Builder
     {
          $this->builder = $builder;

          foreach ($this->filters as $key => $value) {

               if (blank($value)) continue;

               $method = $this->mapper->resolve($key);

               if (method_exists($this, $method)) {
                    $this->$method($value);
               }
          }

          $this->applyRelationFilters();
          return $this->builder;
     }

     protected function addRelationCondition(string $relation, \Closure $callback): void
     {
          $this->relationConditions[$relation][] = $callback;
     }

     protected function applyRelationFilters(): void
     {
          foreach ($this->relationConditions as $relation => $conditions) {
               $this->builder->whereHas(
                    $relation,
                    function ($query) use ($conditions) {
                         foreach ($conditions as $callback) {
                              $callback($query);
                         }
                    }
               );
          }
     }
}
