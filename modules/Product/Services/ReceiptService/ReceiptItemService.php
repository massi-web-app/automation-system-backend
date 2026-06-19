<?php

namespace Modules\Product\Services\ReceiptService;

use Modules\Product\Repositories\ReceiptItemRepository;

class ReceiptItemService
{

     public function __construct(
          private ReceiptItemRepository $repository,
     ) {}


     public function productHasReceiver(int $productId, int $batchId, int $serialItem): bool
     {
          return $this->repository
               ->whereNotExit()
               ->whereHasSignedGenerateReceipt()
               ->whereProductSerial(
                    $productId,
                    $batchId,
                    $serialItem
               )
               ->exists();
     }

     public function productHasHistory(int $productId, int $batchId, int $serialItem): bool
     {
          return $this->repository
               ->whereProductSerial(
                    $productId,
                    $batchId,
                    $serialItem
               )
               ->exists();
     }
}
