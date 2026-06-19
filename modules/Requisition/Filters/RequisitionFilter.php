<?php

namespace Modules\Requisition\Filters;

use Illuminate\Support\Facades\Auth;

class RequisitionFilter extends QueryFilter
{
     public function __construct(array $filters)
     {
          $mapper = new FilterMapper([
               's' => 'search',
               'request_number' => 'requestNumber',
               'request_name' => 'requestName',
               'requester_code' => 'requesterCode',
          ]);

          parent::__construct($filters, $mapper);
     }

     public function search($value): void
     {
          $this->builder->whereLike('subject', "%$value%");
     }

     public function requestNumber($value): void
     {
          $this->builder->whereLike('request_number', "%$value%");
     }

     public function requester($value): void
     {
          $this->builder->where('user_id', $value);
     }

     public function requesterName($value): void
     {
          $this->addRelationCondition(
               'user.colleague',
               function ($query) use ($value) {
                    $query->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$value}%"]);
               }
          );
     }

     public function requesterCode($value): void
     {
          $this->addRelationCondition(
               'user',
               function ($query) use ($value) {
                    $query->where('personal_code', $value);
               }
          );
     }

     public function template($value): void
     {
          $this->builder->where('requisition_template_id', $value);
     }

     public function department($value): void
     {
          $this->builder->where('department_id', $value);
     }

     public function action($value): void
     {
          $this->addRelationCondition(
               'flows',
               function ($query) use ($value) {
                    $query->where('requisition_action_id', $value)
                         ->where('decider_id', Auth::id());
               }
          );
     }

     public function status($value): void
     {
          $this->builder->where('status', $value);
     }

     public function state($value): void
     {
          if ($value === 'open') {
               $this->builder->whereOpen();
               return;
          }

          if ($value === 'close') {
               $this->builder->whereClose();
               return;
          }
     }
}
