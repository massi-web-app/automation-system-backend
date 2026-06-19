<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Product\Http\Rules\CheckQuantityProductRule;
use Modules\Product\Models\Receipt;

class UpdateReceiptItemsRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {

        $receiptItem = $this->route('receiptItem');

        return [
            'quantity' => ['required', 'integer', 'min:1', new CheckQuantityProductRule($receiptItem)],
            'operation' => ['required', Rule::in(['increase', 'decrease'])],
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
