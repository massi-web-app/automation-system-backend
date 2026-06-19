<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\ValidationAttributes\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

trait ValidationProductAttributeAllowedProductCategoryAttributeTrait
{

    public function validateProductAttributeAllowedProductCategoryAttribute(int $categoryId, array $validateData): void
    {

        $allowedAttributes = DB::table('product_category_attribute')
            ->where('product_category_id', $categoryId)
            ->pluck('product_attribute_id')
            ->toArray();

        $submittedAttributes = [];

        foreach ($validateData['general_attributes'] ?? [] as $attributeGroup) {
            $submittedAttributes = array_merge($submittedAttributes, array_keys($attributeGroup));
        }

        foreach ($validateData['specification_attributes'] ?? [] as $attributeGroup) {
            $submittedAttributes = array_merge($submittedAttributes, array_keys($attributeGroup));
        }

        $invalidAttributes = array_diff($submittedAttributes, $allowedAttributes);

        if (!empty($invalidAttributes)) {
            throw ValidationException::withMessages([
                'attributes' => ['ویژگی‌های زیر برای این دسته‌بندی مجاز نیستند: ' . implode('، ', $invalidAttributes)],
            ]);
        }
    }
}

