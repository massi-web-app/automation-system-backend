<?php

namespace Modules\Product\Actions\ProductBatch;

use Illuminate\Support\Facades\DB;
use Modules\Product\DTOs\ProductQuantityChangeDTO;
use Modules\Product\Events\SerialItemDeletedEvent;
use Modules\Product\Services\ProductAttributeValueService\ProductAttributeValueService;
use Modules\Product\Services\ReceiptService\ReceiptItemService;

class DeleteItemAction
{
     public function __construct(
          protected ReceiptItemService $receiptItemService,
          protected ProductAttributeValueService $attrValueService,
     ) {}

     public function execute(int $productId, int $batchId, array $items): void
     {
          DB::beginTransaction();

          foreach ($items as $item) {
               $this->deleteItem($productId, $batchId, $item);
          }

          SerialItemDeletedEvent::dispatch(new ProductQuantityChangeDTO(
               $productId,
               $batchId,
               count($items)
          ));

          DB::commit();
     }

     private function deleteItem(int $productId, int $batchId, int $serialItem): void
     {
          if ($this->receiptItemService->productHasHistory($productId, $batchId, $serialItem)) {
               $this->attrValueService->deleteItem($productId, $batchId, $serialItem);
               return;
          }

          $this->attrValueService->forceDeleteItem($productId, $batchId, $serialItem);
     }
}
