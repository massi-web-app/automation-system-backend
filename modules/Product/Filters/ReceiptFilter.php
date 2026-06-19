<?php

namespace Modules\Product\Filters;

use Illuminate\Support\Arr;

class ReceiptFilter extends QueryFilter
{
     public function __construct(array $filters)
     {
          $mapper = new FilterMapper([
               's' => 'search',
               'generate_type' => 'generateType',
               'created_at' => 'createdAt',
               'receipt_number' => 'receiptNumber'
          ]);

          parent::__construct($filters, $mapper);
     }

     public function search($value): void
     {
          $this->builder->whereLike('receipt_number', "%$value%");
     }

     public function type($value): void
     {
          $this->builder->where('recipient_type', $value);
     }

     public function generateType($value): void
     {
          $this->builder->where('recipient_generation_type', $value);
     }

     public function status($value): void
     {
          $this->builder->where('status', $value);
     }

     public function createdAt(array $values): void
     {
          if (Arr::has($values, 'start')) {
               $this->builder->whereDate(
                    'created_at',
                    '>=',
                    $values['start']
               );
          }

          if (Arr::has($values, 'end')) {
               $this->builder->whereDate(
                    'created_at',
                    '<=',
                    $values['end']
               );
          }
     }

     public function recipient(array $values): void
     {
          $this->builder->where('recipient_type', data_get($values, 'type'));

          if (Arr::has($values, 'id')) {
               $this->builder->where('recipient_id', data_get($values, 'id'));
          }
     }

     public function receiptNumber($value): void
     {
          $this->builder->whereLike('receipt_number', "$value%");
     }
}
