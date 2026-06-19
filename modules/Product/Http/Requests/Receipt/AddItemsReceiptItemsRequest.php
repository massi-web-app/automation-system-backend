<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Product\Http\Rules\ProductBatchValidation;
use Modules\Product\Http\Rules\SerialIndexRequiredRule;

class AddItemsReceiptItemsRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {


        return [

            'add' => 'nullable|array|max:100',

            'add.*' => [
                new SerialIndexRequiredRule($this->all(), 'add'),
            ],
            'add.*.product_id' => [
                'required_with:add',
                'integer',
                'exists:products,id',
            ],

            'add.*.product_batch_id' => [
                'required_with:add',
                'integer',
                'exists:product_batches,id',
                new ProductBatchValidation()
            ],

            'add.*.quantity' => [
                'required_with:add',
                'integer',
                'min:1',
            ],

            'add.*.serial_item_index' => [
                'sometimes',
                'nullable',
                'integer',
                'min:1',
            ],

            'add.*.notes' => 'nullable|string|max:500',
        ];
    }

    public function attributes(): array
    {
        return [
            "add.*.notes" => 'توضیحات',
            "add.*.serial_item_index" => 'شناسه سریالی',
            "add.*.quantity" => 'موجودی',
            "add.*.product_batch_id" => 'شناسه دسته محصول',
            "add.*.product_id" => 'شناسه محصول',
            "add" => 'آیتم‌ها',
            "add.*" => 'آیتم :position',
        ];
    }
}
