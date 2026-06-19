<?php

namespace Modules\Product\Actions\ProductBatch;

use Illuminate\Support\Facades\DB;
use Modules\Product\Models\ProductBatch;
use Illuminate\Validation\ValidationException;

class DestroyAction
{
     public function execute(ProductBatch $batch): void
     {
          $this->validate($batch);
          
          DB::beginTransaction();

          if ($this->existsHistoryReceiptOrComposition($batch)) {
               $this->handleSoftDelete($batch);
          } else {
               $this->handleForceDelete($batch);
          }

          DB::commit();
     }

     private function validate(ProductBatch $batch)
     {
          if ($batch->hasDraftReceipt()) {
               throw ValidationException::withMessages([
                    "receipt" => "برای این دسته ، رسیدی در حالت پیش نویس وجود دارد"
               ]);
          };

          if ($batch->hasActiveReceipt()) {
               throw ValidationException::withMessages([
                    "receipt" => "در این دسته کالایی تحویل کاربر وجود دارد"
               ]);
          };
     }

     private function existsHistoryReceiptOrComposition(ProductBatch $batch)
     {
          return $batch->compositions()->exists() || $batch->receiptItems()->withTrashed()->exists();
     }

     private function handleSoftDelete(ProductBatch $batch)
     {
          $batch->attributeValues()->delete();

          $otherBatch = $this->findOtherBatchForProduct($batch->id, $batch->product_id);

          if (is_null($otherBatch)) {
               $this->deleteProductUnit($batch);
               return;
          }

          $this->updateProductUnit($batch, $otherBatch->id);
          $batch->delete();
     }

     private function handleForceDelete(ProductBatch $batch)
     {
          $batch->attributeValues()->forceDelete();

          $otherBatch = $this->findOtherBatchForProduct($batch->id, $batch->product_id);

          if (is_null($otherBatch)) {
               $this->deleteProductUnit($batch, true);
               return;
          }

          $this->updateProductUnit($batch, $otherBatch->id);
          $batch->forceDelete();
     }

     private function findOtherBatchForProduct(int $batchId, int $productId): ?ProductBatch
     {
          return ProductBatch::where('product_id', $productId)
               ->whereKeyNot($batchId)
               ->first();
     }

     private function deleteProductUnit(ProductBatch $batch, $force = false): void
     {
          $deleteMethod = $force ? "forceDelete" : "delete";

          $batch->units()->$deleteMethod();
          $batch->receiptItems()->delete();
          $batch->$deleteMethod();
          if ($this->hasProductHistoryInReceipt($batch)) {
               $batch->product()->delete();
          } else {
               $batch->product()->$deleteMethod();
          }
     }

     private function updateProductUnit(ProductBatch $batch, int $otherBatchId): void
     {
          $batch->product()
               ->decrement('total_quantity', $batch->batch_quantity);

          $batch->units()
               ->update([
                    'product_batch_id' => $otherBatchId
               ]);
     }

     private function hasProductHistoryInReceipt(ProductBatch $batch): bool
     {
          return $batch->productReceiptItems()->withTrashed()->exists();
     }
}
