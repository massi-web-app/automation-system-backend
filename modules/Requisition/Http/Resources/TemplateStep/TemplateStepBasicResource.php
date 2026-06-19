<?php

namespace Modules\Requisition\Http\Resources\TemplateStep;

use Illuminate\Http\Resources\Json\JsonResource;

class TemplateStepBasicResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'signature_required' => (bool) $this->signature_required,

            'receipt_required' => (bool) $this->receipt_required,

            'quote_form_required' => (bool) $this->quote_form_required,
        ];
    }
}
