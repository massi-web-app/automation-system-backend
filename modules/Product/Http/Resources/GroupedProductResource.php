<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupedProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->product_id,
            'title' => $this->product_title,
            'category' => [
                'title' => $this->category_title
            ],
            'min_stock_alert' => $this->min_stock_alert,
            'base_unit' => $this->unit_name ? [
                'name' => $this->unit_name,
                'symbol' => $this->unit_symbol
            ] : null,

            // Batch summary information
            'batch_summary' => [
                'total_batches' => $this->batches_count,
            ],

            // All batches with details
            'batches' => collect($this->batches)->map(function ($batch) {
                return [
                    'id' => $batch['id'],
                    'quantity' => $batch['quantity'],
                    'attributes' => $batch['attributes'],
                    'created_at' => $batch['created_at'],
                    'updated_at' => $batch['updated_at'],
                ];
            })->toArray(),

            'created_at' => $this->product_created_at,
            'updated_at' => $this->product_updated_at,
        ];
    }
}
