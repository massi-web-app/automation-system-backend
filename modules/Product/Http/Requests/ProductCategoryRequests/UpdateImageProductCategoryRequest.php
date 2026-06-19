<?php

namespace Modules\Product\Http\Requests\ProductCategoryRequests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateImageProductCategoryRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            "image" => ["required", "image", "mimes:jpeg,jpg,png", "max:2048"]
        ];
    }
}
