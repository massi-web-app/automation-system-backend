<?php

namespace Modules\Requisition\Service\ActionType\Validation;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Modules\Product\Models\Receipt;
use Modules\Requisition\DTOs\ApplyActionDTO;

class ValidateRequireReceipt
{
    public function __invoke(ApplyActionDTO $data, Closure $next)
    {
        if ($this->noReceiptNeeded($data->flow->templateStep)) return $next($data);

        $receipt = Receipt::where('requisition_id', $data->flow->requisition_id)
            ->first();

        if (is_null($receipt)) {
            throw ValidationException::withMessages($this->getNotFoundMessage());
        }

        if ($receipt->status === $receipt::STATUS_SIGNED) return $next($data);

        throw ValidationException::withMessages($this->getSignMessage());
    }

    private function noReceiptNeeded(Model $templateStep): bool
    {
        return !$templateStep->receipt_required;
    }

    private function getNotFoundMessage(): array
    {
        return [
            'receipt' => 'این مرحله نیازمند صدور رسید می‌باشد'
        ];
    }

    private function getSignMessage(): array
    {
        return [
            'receipt' => 'رسید تحویل هنوز امضا نشده است'
        ];
    }
}
