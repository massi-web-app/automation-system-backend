<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Product\DTOs\ProductSerialItemDTO;
use Modules\Product\Http\Rules\CanCreateReceiptForRequisitionRule;
use Modules\Product\Http\Rules\CheckRecipientIdRule;
use Modules\Product\Http\Rules\ProductBatchValidation;
use Modules\Product\Http\Rules\SerialIndexRequiredRule;
use Modules\Product\Http\Rules\ValidAttributeValueForProductRule;
use Modules\Product\Models\Receipt;

class CreateReceiptRequest extends FormRequest
{

    protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'recipient_type' => [
                'required',
                'string',
                'in:' . implode(',', [Receipt::RECIPIENT_TYPE_COLLEAGUE, Receipt::RECIPIENT_TYPE_DEPARTMENT])
            ],
            'recipient_generation_type' => [
                'required',
                Rule::in([Receipt::RECIPIENT_GENERATE_TYPE, Receipt::RECIPIENT_EXIT_TYPE])
            ],
            'recipient_id' => [
                'required',
                'integer',
                'min:1',
                new CheckRecipientIdRule($this->recipient_type, $this->signer_user_id)
            ],
            "requisition_id" => [
                "nullable",
                "exists:requisitions,id",
                new CanCreateReceiptForRequisitionRule()
            ],
            'signer_user_id' => 'nullable|integer|exists:colleagues,id',
            'description' => 'nullable|string|max:1000',
            'items' => 'required|array',
            'items.*.product_id' => 'required_with:items|integer|exists:products,id',
            "items.*" => [
                new SerialIndexRequiredRule($this->all(), 'items', $this->recipient_generation_type)
            ],
            'items.*.product_batch_id' => [
                'required_with:items',
                'integer',
                'exists:product_batches,id',
                new ProductBatchValidation()

            ],
            'items.*.quantity' => 'required_with:items|integer|min:1',
            'items.*.serial_item_index' => [
                'sometimes',
                'integer',
            ],
            'items.*.notes' => 'nullable|string|max:500',

            'items.*.update_items.*' => Rule::forEach(function ($updateItems, $attribute) {
                $itemIndex = explode('.', $attribute)[1];
                $item = $this->input("items.$itemIndex");
                return [
                    ValidAttributeValueForProductRule::make($this->getProductSerialItem($item)),
                ];
            }),
        ];
    }


    public function messages(): array
    {
        return [
            'signer_id.required_if' => 'انتخاب امضاکننده برای دپارتمان الزامی است.',
            'signer_id.prohibited_if' => 'هنگام ارسال به کاربر، نباید امضاکننده انتخاب شود.',
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    private function getProductSerialItem(array $item)
    {
        return ProductSerialItemDTO::make(
            $item['serial_item_index'],
            $item['product_id'],
            $item['product_batch_id']
        );
    }
}
