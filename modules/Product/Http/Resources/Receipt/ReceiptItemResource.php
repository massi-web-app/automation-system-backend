<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Modules\Product\Models\ProductAttributeValue;

class ReceiptItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $attribute_values = $this->findAttributeValue($this->product_id, $this->product_batch_id, $this->serial_item_index);
        return [
            'id' => $this->id,
            'product' => $this->whenLoaded('product', function () {
                return [
                    'title' => $this->product->title,
                ];
            }),
            'product_info' => [
                'attributes' => $attribute_values->map(function ($attribute_value) {
                    return [
                        'name' => $attribute_value->attribute->name,
                        'value' => $attribute_value->attribute->is_selectable ? $attribute_value->selectedOption->name : $attribute_value->value,
                    ];
                }),
            ],
            'quantity' => $this->quantity,
            'serial_item_index' => $this->serial_item_index,
            'is_serial_product' => $this->isSerialProduct(),
            'notes' => $this->notes,
            'created_at' => $this->created_at?->timestamp,
        ];
    }


    public function findAttributeValue(int $productId, int $productBatchId, int $serialItemIndex = null): Collection
    {
        return ProductAttributeValue::query()
            ->with(['attribute', 'selectedOption'])
            ->where('product_id', $productId)
            ->where('product_batch_id', $productBatchId)
            ->where('serial_item_index', $serialItemIndex)
            ->get();

    }

}
