<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Models\Receipt;

class ShowListReceiptResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'receipt_number' => $this->receipt_number,
            'receipt_type' => $this->recipient_type === Receipt::RECIPIENT_TYPE_COLLEAGUE ? 'رسید برای کاربر' : 'رسید برای دپارتمان',
            'receipt_name' => $this->recipient_type === Receipt::RECIPIENT_TYPE_COLLEAGUE ?
                $this->recipient->first_name . '-' . $this->recipient->last_name : $this->recipient->title,
            'issuer_user' => $this->issuer->first_name . '-' . $this->issuer->last_name,
            'status' => $this->status,
            'signer_user_id' => $this->recipient_type === Receipt::RECIPIENT_TYPE_DEPARTMENT ?
                $this->signer->first_name . '-' . $this->signer->last_name : null,
            'description' => $this->description,
            'generation_type' => $this->recipient_generation_type,
            'items_count' => $this->items->count(),
        ];

    }

}
