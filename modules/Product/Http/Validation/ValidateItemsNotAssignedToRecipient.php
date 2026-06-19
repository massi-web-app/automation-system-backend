<?php

namespace Modules\Product\Http\Validation;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Validation\Validator;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;
use Modules\Product\Repositories\ProductCompositionRepository;

class ValidateItemsNotAssignedToRecipient
{
    public function __construct(
        private array $items
    ) {}

    public function __invoke(Validator $validator): void
    {
        foreach ($this->items as $index => $item) {
            $isAssignedToRecipient = ReceiptItem::query()
                ->where('product_id', $item['child_product_id'])
                ->where('product_batch_id', $item['child_product_batch_id'])
                ->where('serial_item_index', $item['child_index_id'])
                ->whereNull('returned_at')
                ->whereNull('exit_receipt_id')
                ->whereHas('receipt', function ($query) {
                    $query->where('recipient_generation_type', Receipt::RECIPIENT_GENERATE_TYPE)
                        ->where('status', Receipt::STATUS_SIGNED);
                })
                ->exists();

            if ($isAssignedToRecipient) {
                $validator->errors()->add(
                    "items.{$index}.child_product_id",
                    'این کالا در حال حاضر دست شخص است و امکان اتصال آن به کالای دیگر وجود ندارد.'
                );
            }
        }
    }
}
