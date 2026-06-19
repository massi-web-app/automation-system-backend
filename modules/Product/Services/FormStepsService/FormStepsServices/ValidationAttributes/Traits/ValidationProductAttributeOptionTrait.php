<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\ValidationAttributes\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

trait ValidationProductAttributeOptionTrait
{

    /**
     * @throws ValidationException
     */
    public function validationAttributeOptions(array $data): bool
    {
        $attributes = array_merge(
            $data['general_attributes'] ?? [],
            $data['specification_attributes'] ?? []
        );


        $attributeIds = [];
        $optionIds = [];
        $attributeOptionPairs = [];

        // جمع‌آوری attribute ها و option ها
        foreach ($attributes as $attributeItem) {
            foreach ($attributeItem as $attributeId => $optionId) {
                $attributeIds[] = $attributeId;
                $optionIds[] = $optionId;
                $attributeOptionPairs[] = [
                    'attribute_id' => $attributeId,
                    'option_id' => $optionId
                ];
            }
        }

        // حذف تکراری‌ها
        $attributeIds = array_unique($attributeIds);
        $optionIds = array_unique($optionIds);

        // یک query برای گرفتن تمام اطلاعات مورد نیاز
        $validationData = $this->getValidationData($attributeIds, $optionIds);

        // چک کردن required attributes
        $this->validateRequiredAttributes($attributeIds, $validationData);

        // اعتبارسنجی attribute-option pairs (اگر attribute ارسال شده)
        if (!empty($attributeOptionPairs)) {
            $this->validateAttributeOptionPairs($attributeOptionPairs, $validationData);
        }

        return true;
    }

    private function getValidationData(array $attributeIds, array $optionIds): array
    {
        // گرفتن تمام attributes که ممکن است required باشند
        $allRequiredAttributes = DB::table('product_attributes')
            ->where('is_required', true)
            ->select('id', 'is_selectable', 'is_required')
            ->get()
            ->keyBy('id');


        // گرفتن اطلاعات attributes ارسال شده
        $attributes = DB::table('product_attributes')
            ->whereIn('id', $attributeIds)
            ->select('id', 'is_selectable', 'is_required')
            ->get()
            ->keyBy('id');

        // گرفتن allowed attribute-option combinations در یک query
        $allowedCombinations = [];
        if (!empty($optionIds)) {
            $allowedCombinations = DB::table('product_attribute_selected')
                ->whereIn('product_attribute_id', $attributeIds)
                ->whereIn('product_attribute_option_id', $optionIds)
                ->select('product_attribute_id', 'product_attribute_option_id')
                ->get()
                ->map(function ($item) {
                    return $item->product_attribute_id . '_' . $item->product_attribute_option_id;
                })
                ->toArray();
        }

        // گرفتن valid options از product_attribute_options
        $validOptions = [];
        if (!empty($optionIds)) {
            $validOptions = DB::table('product_attribute_options')
                ->whereIn('id', $optionIds)
                ->select('id')
                ->get()
                ->pluck('id')
                ->toArray();
        }

        return [
            'attributes' => $attributes,
            'all_required_attributes' => $allRequiredAttributes,
            'allowed_combinations' => array_flip($allowedCombinations),
            'valid_options' => array_flip($validOptions)
        ];
    }

    private function validateAttributeOptionPairs(array $pairs, array $validationData): void
    {
        $errors = [];

        foreach ($pairs as $pair) {
            $attributeId = $pair['attribute_id'];
            $optionId = $pair['option_id'];
            $combinationKey = $attributeId . '_' . $optionId;

            // مرحله 1: بررسی که attribute توی product_attributes موجود باشه
            $attribute = $validationData['attributes']->get($attributeId);
            if (!$attribute) {
                $errors["attribute_$attributeId"] = "ویژگی مورد نظر یافت نشد.";
                continue;
            }

            // مرحله 2: اگر is_selectable = false، نیازی به چک کردن نیست
            if (!$attribute->is_selectable) {
                continue; // پایان کار برای این attribute
            }

            // مرحله 3: اگر is_selectable = true، باید attribute-option توی product_attribute_selected باشه
            if (!isset($validationData['allowed_combinations'][$combinationKey])) {
                $errors["attribute_$attributeId"] = "ویژگی انتخاب‌شده برای این دسته مجاز نیست.";
                continue;
            }

            // مرحله 4: باید option توی product_attribute_options باشه
            if (!isset($validationData['valid_options'][$optionId])) {
                $errors["attribute_option_$attributeId"] = "گزینه انتخاب‌شده برای ویژگی نامعتبر است.";
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function validateRequiredAttributes(array $sentAttributeIds, array $validationData): void
    {
        $errors = [];

        // بررسی تمام required attributes
        foreach ($validationData['all_required_attributes'] as $requiredAttribute) {
            $attributeId = $requiredAttribute->id;

            // اگر required attribute ارسال نشده باشه
            if (!in_array($attributeId, $sentAttributeIds)) {
                $errors["attribute_$attributeId"] = "ویژگی اجباری ارسال نشده است.";
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }
    }
}
