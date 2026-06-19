<?php

namespace Modules\Product\Http\Requests\ProductBatch;

use Illuminate\Validation\Rule;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Product\Http\Rules\SerialItemExists;
use Modules\Product\Http\Rules\SerialItemNotInComposition;
use Modules\Product\Http\Rules\SerialItemNotInReceipt;

class DeleteItemRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        return [

            'product_id' => [
                'required',
                'integer'
            ],

            'product_batch_id' => [
                'required',
                'integer'
            ],

            'serial_items' => [
                'exclude_without:product_batch_id,product_id',
                'required',
                'array',
                'min:1',
            ],

            'serial_items.*' => Rule::forEach(function (string|null $value, string $attribute) {
                return [
                    'required',
                    'integer',
                    $this->existInAttributeValue(),
                    $this->notExistInReceiptItem(),
                    $this->notExistInComposition(),
                ];
            }),
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }

    public function whereProductBatch(Builder $query)
    {
        return $query->where($this->only('product_id', 'product_batch_id'));
    }

    private function existInAttributeValue(): SerialItemExists
    {
        return app(SerialItemExists::class, [
            'productId' => $this->product_id,
            'productBatchId' => $this->product_batch_id,
        ]);
    }

    private function notExistInReceiptItem(): SerialItemNotInReceipt
    {
        return app(SerialItemNotInReceipt::class, [
            'productId' => $this->product_id,
            'productBatchId' => $this->product_batch_id,
        ]);
    }

    private function notExistInComposition(): SerialItemNotInComposition
    {
        return app(SerialItemNotInComposition::class, [
            'productId' => $this->product_id,
            'productBatchId' => $this->product_batch_id,
        ]);
    }
}
