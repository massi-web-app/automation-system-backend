<?php

namespace Modules\Product\Services\ReceiptService;

use Modules\Product\Exceptions\InventoryException;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductBatch;
use Modules\Product\TransformerData\ReceiptData\ReceiptItemDTO;

class InventoryValidationService
{
    /**
     * @throws InventoryException
     * @throws \Exception
     */
    public function validateAvailability(ReceiptItemDTO $itemDTO): bool
    {
        $product = Product::find($itemDTO->productId);

        if (!$product) {
            throw new InventoryException('محصول یافت نشد');
        }


        $batch = ProductBatch::find($itemDTO->productBatchId);

        if (!$batch) {
            throw new InventoryException('دسته محصول یافت نشد');
        }

        if ($batch->product_id !== $product->id) {
            throw new InventoryException('این دسته متعلق به این محصول نیست');
        }




        if ($product->total_quantity < $itemDTO->quantity) {
            throw new InventoryException(
                sprintf(
                    'موجودی کلی در انبار کافی نمی‌باشد. موجودی فعلی: %d، مقدار درخواستی: %d',
                    $product->total_quantity,
                    $itemDTO->quantity
                )
            );
        }


        if ($batch->batch_status_quantity < $itemDTO->quantity) {
            throw new InventoryException(
                sprintf(
                    'موجودی وضعیت فعلی سند کافی نمی‌باشد. موجود: %d، درخواستی: %d',
                    $batch->batch_status_quantity,
                    $itemDTO->quantity
                )
            );
        }




        //calculate total quantity
        $product->decreaseQuantity($itemDTO->quantity);

        //calculate total batch quantity
        $batch->decreaseQuantity($itemDTO->quantity, 'batch_status_quantity');


//        if ($itemDTO->serialItemIndex !== null) {
//            $this->validateSerialProduct($itemDTO);
//        }

        return true;
    }



    private function validateSerialProduct(ReceiptItemDTO $itemDTO): void
    {
        $exists = \DB::table('receipt_items')
            ->join('receipts', 'receipts.id', '=', 'receipt_items.receipt_id')
            ->where('receipt_items.product_id', $itemDTO->productId)
            ->where('receipt_items.serial_item_index', $itemDTO->serialItemIndex)
            ->whereIn('receipts.status', ['draft', 'pending', 'signed'])
            ->exists();

        if ($exists) {
            throw new InventoryException('این محصول سریالی قبلاً رسید صادر شده لطفا رسید خود را بازنگیری کنید.');
        }
    }



}
