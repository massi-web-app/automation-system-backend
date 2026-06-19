<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductPlacementOfGoodsResource extends JsonResource
{

    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'title' => $this->product->title,
            'receipt_number' => $this->receipt->receipt_number,
            'recipient_type' => $this->receipt->recipient_type,
            'signer' => !empty($this->receipt->signer) ?
                $this->receipt->signer->first_name . ' ' . $this->receipt->signer->last_name : '-',
            'recipient' => $this->receipt->recipient,
            'issuer' => $this->receipt->issuer->colleague->first_name . ' ' . $this->receipt->issuer->colleague->last_name,
            'quantity' => empty($this->active_quantity) ? $this->quantity : $this->active_quantity,
        ];

    }


}
