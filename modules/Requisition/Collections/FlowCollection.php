<?php

namespace Modules\Requisition\Collections;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class FlowCollection extends Collection
{

     public function containsDecider(Model $user): bool
     {
          return $this->contains(fn($flow) => $flow->isDecidedBy($user));
     }

     public function activeFlow(): ?Model
     {
          return $this->last(fn($flow) => $flow->isNullAction());
     }

     public function whereActionNotNull(): Collection
     {
          return $this->whereNotNull('requisition_action_id');
     }

     public function whereActionNull(): Collection
     {
          return $this->whereNull('requisition_action_id');
     }

     public function hasOpen(): bool
     {
          return $this->whereNull('requisition_action_id')->isNotEmpty();
     }

     public function sumTotal(): int
     {
          return $this->sum('total');
     }

     public function open(): static
     {
          return $this->whereNull('requisition_action_id')->values();
     }

     public function close(): static
     {
          return $this->whereNotNull('requisition_action_id')->values();
     }
}
