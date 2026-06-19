<?php

namespace Modules\Requisition\DTOs;

use Modules\Requisition\Models\RequisitionAccess;

class AccessGroupDTO
{

     public function __construct(
          public readonly int $id,
          public readonly string $type,
          public readonly string $title,
          public array $items = [],
          public array $subItems = [],
     ) {}


     public function addItem(RequisitionAccess $item): void
     {
          $this->items[] = $item;
     }

     public function addSubItem(RequisitionAccess $item): void
     {
          $this->subItems[] = $item;
     }
}
