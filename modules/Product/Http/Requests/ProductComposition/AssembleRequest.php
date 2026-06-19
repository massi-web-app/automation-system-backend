<?php

namespace Modules\Product\Http\Requests\ProductComposition;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Product\Http\Rules\HasRecipient;
use Modules\Product\Http\Validation\ValidateCompositionChildItems;
use Modules\Product\Http\Validation\ValidateCompositionValueItems;
use Modules\Product\Http\Validation\ValidateItemsNotAssignedToRecipient;

class AssembleRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'parent_product_id' => [
                'required',
                Rule::exists('products', 'id')
            ],

            'parent_product_batch_id' => [
                'required',
                'exists:product_batches,id'
            ],

            'parent_index_id' => [
                'required',
                'integer',
                app(HasRecipient::class, [
                    'productId' => $this->parent_product_id,
                    'productBatchId' => $this->parent_product_batch_id,
                ]),
                Rule::exists('product_attribute_values', 'serial_item_index')
                    ->where('product_id', $this->input('parent_product_id'))
            ],

            'items' => ['required', 'array', 'min:1'],

            'items.*' => ['required_array_keys:child_product_id,child_index_id,child_product_batch_id'],

            'items.*.child_product_id' => [
                'required',
                'different:parent_product_id',
            ],

            'items.*.child_product_batch_id' => [
                'required',
                'exists:product_batches,id',
            ],

            'items.*.child_index_id' => [
                'required',
                'distinct',
                'different:parent_index_id'
            ],

            'date_in' => [
                'required',
                'integer',
                'min:1672531200000',
                'max:9999999999999',
            ],
        ];
    }

    public function after(Validator $validator): array
    {
        if ($validator->fails()) return [];

        return [
            app(
                ValidateCompositionValueItems::class,
                ['items' => $this->input('items')]
            ),

            app(
                ValidateCompositionChildItems::class,
                ['items' => $this->input('items')]
            ),
            app(
                ValidateItemsNotAssignedToRecipient::class,
                ['items' => $this->input('items')]
            ),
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
            'date_in' => [
                'min' => 'تاریخ وارد شده صحیح نیست.',
                'max' => 'تاریخ وارد شده صحیح نیست.',
                'integer' => 'تاریخ وارد شده صحیح نیست.',
            ],
        ];
    }
}
