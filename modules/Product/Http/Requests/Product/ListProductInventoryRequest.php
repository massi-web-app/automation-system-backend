<?php

namespace Modules\Product\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class ListProductInventoryRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'search' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|integer|exists:product_categories,id',
            'low_stock' => 'sometimes|boolean',
            'date_from' => 'sometimes|string',
            'date_to' => 'sometimes|string',
            'created_by' => 'sometimes|integer|exists:users,id',
            'attributes' => 'sometimes|array',
            'attributes.*.attribute_id' => 'required_with:attributes|integer|exists:product_attributes,id',
            'attributes.*.value' => 'required_with:attributes|string',
            'sort_by' => 'sometimes|string|in:title,total_quantity,min_stock_alert,created_at',
            'sort_direction' => 'sometimes|string|in:asc,desc',
            'per_page' => 'sometimes|integer|min:1|max:100'
        ];
    }

    public function attributes(): array
    {
        $attr = trans('products::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
