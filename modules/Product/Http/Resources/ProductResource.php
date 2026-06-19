<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => [
                'title' => $this->category->title
            ],
            'total_quantity' => $this->total_quantity,
            'min_stock_alert' => $this->min_stock_alert,
            'is_low_stock' => $this->total_quantity <= $this->min_stock_alert,
            'base_unit' => $this->getFormattedBaseUnit(),
            'batches_count' => $this->batches_count ?? $this->batches->count(),
            'batches' => ProductBatchResource::collection($this->batches),
            'created_at' => $this->created_at?->timestamp,
            'updated_at' => $this->updated_at?->timestamp,
        ];
    }

    /**
     * Get formatted base unit data
     */
    private function getFormattedBaseUnit(): ?array
    {
        $baseUnit = $this->baseUnit;

        return $baseUnit ? [
            'name' => $baseUnit->name,
            'symbol' => $baseUnit->symbol
        ] : null;
    }
}
