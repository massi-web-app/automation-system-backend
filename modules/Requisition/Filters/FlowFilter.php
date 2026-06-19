<?php

namespace Modules\Requisition\Filters;

class FlowFilter extends QueryFilter
{
     public function __construct(array $filters)
     {
          $mapper = new FilterMapper([
               's' => 'search',
               'request_number' => 'requestNumber',
               'requester_name' => 'requesterName',
               'requester_code' => 'requesterCode',
               'requester' => 'requester',
          ]);

          parent::__construct($filters, $mapper);
     }

     public function search($value): void
     {
          $this->addRelationCondition(
               'requisition',
               function ($query) use ($value) {
                    $query->whereLike('subject', "%$value%");
               }
          );
     }

     public function requestNumber($value): void
     {
          $this->addRelationCondition(
               'requisition',
               function ($query) use ($value) {
                    $query->whereLike('request_number', "%$value%");
               }
          );
     }

     public function requesterName($value): void
     {
          $this->addRelationCondition(
               'requisition',
               function ($query) use ($value) {
                    $query->whereHas('user.colleague', function ($query2) use ($value) {
                         $query2->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$value}%"]);
                    });
               }
          );
     }

     public function requesterCode($value): void
     {
          $this->addRelationCondition(
               'requisition',
               function ($query) use ($value) {
                    $query->whereHas('user', function ($query2) use ($value) {
                         $query2->where('personal_code', $value);
                    });
               }
          );
     }

     public function template($value): void
     {
          $this->addRelationCondition(
               'requisition',
               function ($query) use ($value) {
                    $query->where('requisition_template_id', $value);
               }
          );
     }

     public function department($value): void
     {
          $this->addRelationCondition(
               'requisition',
               function ($query) use ($value) {
                    $query->where('department_id', $value);
               }
          );
     }

     public function action($value): void
     {
          $this->builder->where('requisition_action_id', $value);
     }

     public function requisition($value): void
     {
          $this->builder->where('requisition_id', $value);
     }

     public function requester($value): void
     {
          $this->addRelationCondition(
               'requisition',
               function ($query) use ($value) {
                    $query->where('user_id', $value);
               }
          );
     }
}
