<?php

namespace Modules\SimCharge\Filters;

use Modules\SimCharge\Repositories\OperatorRepository;

class OperatorFilter extends AbstractFilter
{

     public static function repositoryClass(): string
     {
          return OperatorRepository::class;
     }

     protected function mappings(): array
     {
          return [
               'name' => 'name',
          ];
     }

     public function sortable(): array
     {
          return [
               'created_at' => 'created_at',
          ];
     }

     public function name($value)
     {
          $this->repository->where('name', $value);
     }
}
