<?php

namespace Modules\Product\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class ShowPlacementOfGoodsProductsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|integer|exists:products,id',
            'product_batch_id' => 'required|integer|exists:product_batches,id',
            'serial_item_index' => 'nullable|integer',
        ];
    }


}
