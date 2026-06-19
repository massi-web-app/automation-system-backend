<?php

namespace Modules\User\Filters;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;

abstract class QueryFilter
{
     protected array $data;
     protected Builder $builder;

     public function __construct(array $data)
     {
          $this->data = $data;
     }

     public function apply(Builder $builder)
     {
          $this->builder = $builder;

          foreach ($this->data as $name => $value) {
               $method = Str::camel($name);
               if (method_exists($this, $method) && $value !== null) {
                    $this->$method($value);
               }
          }

          return $this->builder;
     }
}
