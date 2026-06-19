<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            
            'receipt_number' => $this->receipt_number,
            'recipient_type' => $this->recipient_type,
            'recipient_id' => $this->recipient_id,

            'status' => $this->status,
            'status_label' => $this->getStatusLabel(),

            'issued_at' => $this->issued_at?->getTimestampMs(),
            'signed_at' => $this->signed_at?->getTimestampMs(),
            'created_at' => $this->created_at?->getTimestampMs(),
            'updated_at' => $this->updated_at?->getTimestampMs(),
        ];
    }

    private function getStatusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'پیش‌نویس',
            'pending' => 'در انتظار تایید',
            'signed' => 'امضا شده',
            'cancelled' => 'لغو شده',
            default => 'نامشخص'
        };
    }
}
