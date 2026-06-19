<?php

namespace Modules\Requisition\Service\RequisitionAccess;

use Modules\Requisition\DTOs\AccessGroupDTO;
use Modules\Requisition\Models\RequisitionAccess;

class AccessGrouperService
{

     public function group(iterable $accesses): array
     {
          $grouped = $this->groupBy($accesses, 'resource_type');

          $result = [];

          $this->handleRequisitionTypes($grouped, $result);
          $this->handleTemplates($grouped, $result);

          return array_values($result);
     }

     private function handleRequisitionTypes(array $grouped, array &$result): void
     {
          foreach ($grouped['requisition_type'] ?? [] as $item) {
               $dto = $this->getOrCreate($result, $item);
               $dto->addItem($item);
          }
     }

     private function getOrCreate(array &$result, RequisitionAccess $item): AccessGroupDTO
     {
          $key = $item->resource_type . '_' . $item->resource_id;

          if (!isset($result[$key])) {
               $result[$key] = new AccessGroupDTO(
                    $item->resource_id,
                    $item->resource_type,
                    $item->resource->title,
               );
          }
          return $result[$key];
     }

     private function handleTemplates(array $grouped, array &$result): void
     {
          foreach ($grouped['requisition_template'] ?? [] as $item) {
               $parentId = $item->resource->requisition_type_id;
               $parentKey = 'requisition_type_' . $parentId;

               if (isset($result[$parentKey])) {
                    $result[$parentKey]->addSubItem($item);
                    continue;
               }

               $dto = $this->getOrCreate($result, $item);
               $dto->addItem($item);
          }
     }

     private function groupBy(iterable $items, string $key): array
     {
          $result = [];

          foreach ($items as $item) {
               $result[$item->$key][] = $item;
          }

          return $result;
     }
}
