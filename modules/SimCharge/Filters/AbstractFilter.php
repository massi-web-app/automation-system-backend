<?php

namespace Modules\SimCharge\Filters;

use Illuminate\Support\Arr;
use Modules\SimCharge\Contracts\FilterInterface;
use Modules\SimCharge\Repositories\AbstractRepository;

abstract class AbstractFilter implements FilterInterface
{
     protected AbstractRepository $repository;

     protected array $filters = [];

     public function __construct(array $filters = [])
     {
          $this->filters = $filters;
     }

     abstract protected function mappings(): array;
     abstract protected function sortable(): array;
     abstract public static function repositoryClass(): string;

     public function apply(AbstractRepository $repository): void
     {
          $this->repository = $repository;

          foreach ($this->filters as $input => $value) {
               $this->applyFilter($input, $value);
          }
     }

     private function applyFilter($input, $value)
     {
          if ($input === 'sorts') {
               $this->applySort($value);
               return;
          }

          $map = $this->getMap($input, $value);

          if (is_null($map)) return;

          if (is_string($map) && method_exists($this, $map)) {
               $this->$map($value);
               return;
          }

          if (is_array($map) && isset($map['relation'], $map['filter'])) {
               $this->applyRelationFilter($map['relation'], $map['filter'], $value);
          }
     }

     protected function applySort(array $sorts): void
     {
          foreach ($sorts as $column => $direction) {

               if (!Arr::exists($this->sortable(), $column)) {
                    continue;
               }

               $field = $this->sortable()[$column];

               $this->repository->orderBy($field, $direction);
          }
     }

     private function getMap($input, $value)
     {
          return (filled($value)) ?
               data_get($this->mappings(), $input) :
               null;
     }

     private function applyRelationFilter(string $relation, string $filterClass, mixed $values): void
     {
          /** @var AbstractFilter $relatedFilter */
          $relatedFilter = app($filterClass, ['filters' => $values]);

          $relatedRepositoryClass = $filterClass::repositoryClass();

          $this->repository->relation($relation, function ($query) use ($relatedFilter, $relatedRepositoryClass) {
               /** @var AbstractRepository $repo */
               $repo = $relatedRepositoryClass::makeForQuery($query);
               $relatedFilter->apply($repo);
          });
     }
}
