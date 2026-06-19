<?php

namespace Modules\SimCharge\Filters;

use Modules\SimCharge\Repositories\SimChargeRepository;

class SimChargeFilter extends AbstractFilter
{

     public static function repositoryClass(): string
     {
          return SimChargeRepository::class;
     }

     protected function mappings(): array
     {
          return [

               'code' => 'code',
               'amount' => 'amount',

               'created_by' => 'cratedBy',
               'operator_id' => 'operatorId',
               'usage_status' => 'usageStatus',
               'health_status' => 'healthStatus',

               'start_date' => 'startDate',
               'end_date' => 'endDate',

               'operator' => [
                    'relation' => 'operator',
                    'filter' => OperatorFilter::class
               ],
          ];
     }

     public function sortable(): array
     {
          return [
               'code' => 'code',
               'amount' => 'amount',
               'created_by' => 'created_by',
               'operator' => 'operator_id',
               'created_at' => 'created_at',
               'usage_status' => 'usage_status',
               'health_status' => 'health_status',
          ];
     }

     public function code($value): void
     {
          $this->repository->whereLikeCode($value);
     }

     public function amount($value): void
     {
          $this->repository->whereAmount($value);
     }

     public function operatorId($value): void
     {
          $this->repository->whereOperator($value);
     }

     public function startDate($value): void
     {
          $this->repository->whereStartDate($value);
     }

     public function endDate($value): void
     {
          $this->repository->whereEndDate($value);
     }

     public function cratedBy($value): void
     {
          $this->repository->where('created_by', $value);
     }

     public function usageStatus($value): void
     {
          $this->repository->where('usage_status', $value);
     }

     public function healthStatus($value): void
     {
          $this->repository->where('health_status', $value);
     }
}
