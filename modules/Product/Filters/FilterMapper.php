<?php

namespace Modules\Product\Filters;

class FilterMapper
{

     public function __construct(
          protected array $map = []
     ) {}

     public function resolve(string $key): string
     {
          return data_get($this->map, $key, $key);
     }
}
