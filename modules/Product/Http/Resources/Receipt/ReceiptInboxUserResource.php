<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Models\Receipt;

class
ReceiptInboxUserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $type = '';
        $recipient_for = '';
        $signer = null;
        $signer_personal_code = '';
        $colleague_id = '';

        if ($this->recipient_type === Receipt::RECIPIENT_TYPE_COLLEAGUE) {
            $type = 'رسید برای کاربر مشخص';
            $recipient_for = $this->recipient->first_name . '-' . $this->recipient->last_name;
            $signer_personal_code = !empty($this->recipient->user) ? $this->recipient->user->personal_code : 'کاربر فاقد رسید';
            $colleague_id = $this->recipient->id;
        } else {
            $type = 'رسید دپارتمان';
            $recipient_for = $this->recipient->title;
            $signer = $this->signer->first_name . '-' . $this->signer->last_name;
            $signer_personal_code = $this->signer->user->personal_code;
            $colleague_id = $this->signer->id;
        }


        return [
            'id' => $this->id,
            'type_receipt' => $this->recipient_generation_type,
            "receipt_number" => $this->receipt_number,
            'type' => $type,
            'colleague_id' => $colleague_id,
            'recipient_for' => $recipient_for,
            'signer' => $signer,
            'status' => $this->status,
            'description' => $this->description,
            'issuer_user_id' => $this->issuer->colleague->first_name . ' ' . $this->issuer->colleague->last_name,
            'personal_code' => $signer_personal_code,
            'items_count' => $this->whenCounted('items_count')
        ];
    }
}
