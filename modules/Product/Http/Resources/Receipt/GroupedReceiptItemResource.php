<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Models\ProductAttributeValue;

class GroupedReceiptItemResource extends JsonResource
{

    private static $attributesCache = [];

    public function toArray($request): array
    {
        $firstItem = $this->first();


        $serialIndexes = $this->whereNotNull('serial_item_index')
            ->pluck('serial_item_index')
            ->toArray();

        $attributes = $this->getCachedAttributes(
            $firstItem->product_id,
            $firstItem->product_batch_id,
            $serialIndexes
        );


        return [
            'id' => $firstItem->id,
            'product_id' => $firstItem->product_id,
            'product_batch_id' => $firstItem->product_batch_id,
            'product_title' => $firstItem->product->title ?? null,
            'quantity' => $this->sum('quantity'),
            'general_attributes' => $attributes['general'],
            'serial_items' => $attributes['serial_items'],
            'has_serial' => !empty($serialIndexes),
            'notes' => $this->pluck('notes')->filter()->unique()->implode(', '),
            'created_at' => $firstItem->created_at?->timestamp
        ];
    }


    private function getCachedAttributes($productId, $productBatchId, array $serialIndexes)
    {
        $cacheKey = "{$productId}_{$productBatchId}_" . implode('_', $serialIndexes);

        if (!isset(self::$attributesCache[$cacheKey])) {
            self::$attributesCache[$cacheKey] = $this->loadAttributes(
                $productId,
                $productBatchId,
                $serialIndexes
            );
        }

        return self::$attributesCache[$cacheKey];
    }

    /**
     * Load attributes از دیتابیس
     */
    private function loadAttributes($productId, $productBatchId, array $serialIndexes)
    {
        $query = ProductAttributeValue::query()
            ->with(['attribute', 'selectedOption', 'attributeType'])
            ->where('product_id', $productId)
            ->where('product_batch_id', $productBatchId);

        if (!empty($serialIndexes)) {
            $query->where(function ($q) use ($serialIndexes) {
                $q->whereNull('serial_item_index')
                    ->orWhereIn('serial_item_index', $serialIndexes);
            });
        } else {
            $query->whereNull('serial_item_index');
        }

        $attributes = $query->get();

        return $this->formatAttributes($attributes, $serialIndexes);
    }


    private function formatAttributes($attributes, array $serialIndexes): array
    {
        $general = $attributes->whereNull('serial_item_index')
            ->map(function ($attr) {
                return [
                    'name' => $attr->attribute->name ?? '',
                    'value' => $this->getAttributeValue($attr),
                    'type' => $this->getAttributeType($attr)
                ];
            })->values()->toArray();

        $serialItems = [];
        if (!empty($serialIndexes)) {
            $serialGrouped = $attributes->whereNotNull('serial_item_index')
                ->groupBy('serial_item_index');

            foreach ($serialIndexes as $index) {
                $serialItems[] = [
                    'serial_index' => $index,
                    'attributes' => isset($serialGrouped[$index])
                        ? $serialGrouped[$index]->map(function ($attr) {
                            return [
                                'name' => $attr->attribute->name ?? '',
                                'value' => $this->getAttributeValue($attr),
                                'type' => $this->getAttributeType($attr)
                            ];
                        })->values()->toArray()
                        : []
                ];
            }
        }

        return [
            'general' => $general,
            'serial_items' => $serialItems
        ];
    }

    private function getAttributeValue($attr)
    {
        if ($attr->attribute && $attr->attribute->is_selectable) {
            return $attr->selectedOption->name ?? $attr->value;
        }
        return $attr->value;
    }

    private function getAttributeType($attr)
    {
        return $attr->attributeType->title;
    }

    public static function clearCache(): void
    {
        self::$attributesCache = [];
    }
}
