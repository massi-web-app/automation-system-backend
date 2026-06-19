<?php

namespace Modules\Product\Http\Requests\ProductBatch;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDamagedQuantityRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'action' => [
                'required',
                Rule::in(['increase', 'decrease']),
            ],

            'quantity' => [
                'required',
                'numeric',
                'min:0',
                'max:' . $this->maxAllowedQuantity()
            ],

        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    public function messages(): array
    {
        return [
            'quantity.max' => $this->maxMessage(),
        ];
    }

    private function maxAllowedQuantity(): float
    {
        $batch = $this->route('batch');

        return match ($this->input('action')) {
            'increase' => $batch->batch_status_quantity,
            'decrease' => $batch->damaged_quantity,
            default => 0
        };
    }

    private function maxMessage()
    {
        return match ($this->input('action')) {
            'increase' => 'تعداد وارد شده بیشتر از تعداد باقیمانده است',
            'decrease' => 'تعداد وارد شده بیشتر از تعداد فعلی میباشد',
            default => 'مقدار نا معتبر',
        };
    }
}
