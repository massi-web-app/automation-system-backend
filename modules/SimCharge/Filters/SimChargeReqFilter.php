<?php

namespace Modules\SimCharge\Filters;

use Illuminate\Support\Facades\Auth;
use Modules\SimCharge\Repositories\SimChargeReqRepository;

class SimChargeReqFilter extends AbstractFilter
{
     public static function repositoryClass(): string
     {
          return SimChargeReqRepository::class;
     }

     protected function mappings(): array
     {
          return [
               'requested_by' => 'requestedBy',
               'requested_amount' => 'requestedAmount',
               'operator_id' => 'operatorId',
               'target_kind' => 'targetKind',
               'target_type' => 'targetType',
               'target_id' => 'targetId',
               'start_date' => 'startDate',
               'end_date' => 'endDate',
               'is_assigned' => 'isAssigned',

               'operator' => [
                    'relation' => 'operator',
                    'filter' => OperatorFilter::class
               ],

               'sim_charge' => [
                    'relation' => 'simCharges',
                    'filter' => SimChargeFilter::class
               ]

          ];
     }

     public function sortable(): array
     {
          return [
               'requested_by' => 'requested_by',
               'requested_amount' => 'requested_amount',
               'assigned_amount' => 'assigned_amount',
               'operator' => 'operator_id',
               'created_at' => 'created_at',
          ];
     }

     public function requestedBy($value): void
     {
          $this->repository->whereRequestedBy($value);
     }

     public function requestedAmount($value): void
     {
          $this->repository->whereRequestedAmount($value);
     }

     public function operatorId($value): void
     {
          $this->repository->whereOperator($value);
     }

     public function targetKind($value): void
     {
          $this->repository->whereTargetKind($value);
     }

     public function targetType($value): void
     {
          $this->repository->whereTargetType($value);
     }

     public function targetId($value): void
     {
          $this->repository->whereTargetId($value);
     }

     public function startDate($value): void
     {
          $this->repository->whereStartDate($value);
     }

     public function endDate($value): void
     {
          $this->repository->whereEndDate($value);
     }

     public function isAssigned($value)
     {
          $userId = Auth::id();

          ($value) ?
               $this->repository->whereAssignUser($userId) :
               $this->repository->whereRequestedBy($userId);
     }
}
