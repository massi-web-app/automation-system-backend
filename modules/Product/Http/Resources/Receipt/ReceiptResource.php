<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Department\Http\Resources\DepartmentResource;
use Modules\Product\Http\Resources\UserResource;

class ReceiptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'receipt_number' => $this->receipt_number,
            'recipient_type' => $this->recipient_type,
            'recipient_id' => $this->recipient_id,
            'recipient' => $this->whenLoaded('recipient', function () {
                return [
                    'id' => $this->recipient->id,
                    'name' => $this->recipient->name ?? $this->recipient->title,
                ];
            }),
            'issuer' => $this->whenLoaded('issuer', function () {
                return [
                    'id' => $this->issuer->id,
                    'name' => $this->issuer->name,
                ];
            }),
            'signer' => $this->whenLoaded('signer', function () {
                return [
                    'id' => $this->signer->id,
                    'name' => $this->signer->name,
                ];
            }),
            'status' => $this->status,
            'status_label' => $this->getStatusLabel(),
            'description' => $this->description,
            'can_be_edited' => $this->canBeEdited(),
            'items' => ReceiptItemResource::collection($this->whenLoaded('items')),
            'items_count' => $this->when(!$this->relationLoaded('items'), $this->items_count),
            'total_quantity' => $this->when($this->relationLoaded('items'), function () {
                return $this->items->sum('quantity');
            }),
            'issued_at' => $this->issued_at?->timestamp,
            'signed_at' => $this->signed_at?->timestamp,
            'created_at' => $this->created_at?->timestamp,
            'updated_at' => $this->updated_at?->timestamp,
        ];
    }

    private function getStatusLabel(): string
    {
        return match($this->status) {
            'draft' => 'پیش‌نویس',
            'pending' => 'در انتظار تایید',
            'signed' => 'امضا شده',
            'cancelled' => 'لغو شده',
            default => 'نامشخص'
        };
    }

}
