<?php

declare(strict_types=1);

namespace Modules\Product\Services\ReceiptService;

use Illuminate\Support\Facades\DB;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;
use Modules\Product\Services\ProductComposition\ProductCompositionService;

readonly class SignRecipientService
{


    public function __construct(protected ProductCompositionService $productCompositionService)
    {

    }


    public function sign(string $status, Receipt $receipt): void
    {
        try {
            DB::beginTransaction();

            if ($status === Receipt::STATUS_SIGNED) {
                $receipt->update([
                    'status' => Receipt::STATUS_SIGNED,
                    'signed_at' => now(),
                ]);

                if ($receipt->recipient_generation_type === Receipt::RECIPIENT_EXIT_TYPE) {
                    $receiptItemFind = ReceiptItem::query()
                        ->where('exit_receipt_id', $receipt->id)
                        ->where(function ($query) {
                            $query->whereNull('active_quantity')
                                ->orWhere('active_quantity', '<=', 0);
                        })
                        ->get();

                    if ($receiptItemFind->isNotEmpty()) {
                        ReceiptItem::query()
                            ->where('exit_receipt_id', $receipt->id)
                            ->update(['returned_at' => now()]);
                    }

                    $this->productCompositionService->detach($receipt->items()->orderBy('id', 'desc')->first());
                    $this->restoreQuantity($receipt->items);


                }
            } else {

                if ($receipt->recipient_generation_type !== Receipt::RECIPIENT_EXIT_TYPE) {
                    $this->restoreQuantity($receipt->items);
                }


                $this->manageProductQuantityPublic($receipt->items);


                $receipt->update([
                    'status' => Receipt::STATUS_REJECT,
                    'signed_at' => now(),
                ]);
            }

            DB::commit();

        } catch (\Throwable $exception) {
            DB::rollBack();
            throw $exception;
        }
    }


    private function restoreQuantity($items): void
    {
        $items->load(['batch', 'product']);
        $items->map(function ($item) {
            if ($item->quantity > 0) {
                $item->product->increaseQuantity($item->quantity);
                $item->batch->increaseQuantity($item->quantity, 'batch_status_quantity');
            }
        });


    }

    private function manageProductQuantityPublic(mixed $items): void
    {
        foreach ($items as $item) {
            $receipt_exit_item_exit = ReceiptItem::query()
                ->where('exit_receipt_id', $item->receipt_id)->first();
            if (!empty($receipt_exit_item_exit)) {
                if (!is_null($receipt_exit_item_exit->active_quantity) || $receipt_exit_item_exit->active_quantity > 0) {
                    ReceiptItem::query()
                        ->where(['exit_receipt_id' => $item->receipt_id])
                        ->whereNull('returned_at')
                        ->update([
                            'active_quantity' => DB::raw('active_quantity + ' . (int)$item->quantity),
                        ]);
                }
            }

        }

    }


}
