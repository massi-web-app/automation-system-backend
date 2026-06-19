<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\ValidationAttributes\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

trait ValidationProductAttributeGlobalTrait
{
    private $attributesCache = null;

    public function validateGeneralAttributes($validator, array $data): void
    {
        if (!isset($data['general_attributes']) || !is_array($data['general_attributes'])) {
            return;
        }

        $this->loadAttributesCache($data);

        $keys = [];

        foreach ($data['general_attributes'] as $index => $item) {
            $key = array_key_first($item);

            if (!$this->isValidAttributeKey($key)) {
                $validator->errors()->add("ویژگی عمومی.{$index}", "کلید ویژگی عمومی.{$index} باید عدد معتبر از جدول ویژگی ها باشد.");
                continue;
            }

            if (!$this->isGeneralAttribute($key)) {
                $validator->errors()->add("ویژگی عمومی.{$index}", "کلید {$key} یک ویژگی عمومی نیست و نمی‌تواند در ویژگی عمومی استفاده شود.");
                continue;
            }

            if (in_array($key, $keys)) {
                $validator->errors()->add("ویژگی عمومی.{$index}", "کلید {$key} در ویژگی عمومی.{$index} تکراری است.");
                continue;
            }

            $keys[] = $key;
        }
    }

    public function validateSpecificationAttributes($validator, array $data): void
    {
        if (!isset($data['specification_attributes']) || !is_array($data['specification_attributes'])) {
            return;
        }

        // اول cache رو لود می‌کنیم
        $this->loadAttributesCache($data);

        $values = [];

        foreach ($data['specification_attributes'] as $index => $item) {
            $key = array_key_first($item);
            $value = array_values($item)[0];

            if (!$this->isValidAttributeKey($key)) {
                $validator->errors()->add("ویژگی سریالی.{$index}", "کلید ویژگی سریالی.{$index} باید عدد معتبر از جدول ویژگی ها باشد.");
                continue;
            }

            if ($this->isGeneralAttribute($key)) {
                $validator->errors()->add("ویژگی سریالی.{$index}", "کلید {$key} یک ویژگی عمومی است و نمی‌تواند در ویژگی سریالی استفاده شود.");
                continue;
            }

            if (in_array($value, $values)) {
                $validator->errors()->add("ویژگی سریالی.{$index}", "مقدار {$value} در ویژگی سریالی.{$index} تکراری است.");
                continue;
            }

            $values[] = $value;
        }
    }

    private function loadAttributesCache(array $data): void
    {
        if ($this->attributesCache !== null) {
            return;
        }

        $allIds = [];

        if (isset($data['general_attributes'])) {
            foreach ($data['general_attributes'] as $item) {
                $allIds[] = array_key_first($item);
            }
        }

        if (isset($data['specification_attributes'])) {
            foreach ($data['specification_attributes'] as $item) {
                $allIds[] = array_key_first($item);
            }
        }

        $allIds = array_filter(array_unique($allIds), 'is_numeric');

        if (empty($allIds)) {
            $this->attributesCache = collect();
            return;
        }

        $this->attributesCache = DB::table('product_attributes')
            ->whereIn('id', $allIds)
            ->select('id', 'is_general')
            ->get()
            ->keyBy('id');
    }

    private function isValidAttributeKey($key): bool
    {
        if (!is_numeric($key)) {
            return false;
        }

        return $this->attributesCache->has($key);
    }

    private function isGeneralAttribute($key): bool
    {
        $attribute = $this->attributesCache->get($key);
        return $attribute && $attribute->is_general;
    }

    public function validateWithCache($validator, array $data): void
    {
        //load attribute from cache
        $this->loadAttributesCache($data);

        $this->validateGeneralAttributesFromCache($validator, $data);
        // $this->validateSpecificationAttributesFromCache($validator, $data);
    }

    private function validateGeneralAttributesFromCache($validator, array $data): void
    {
        if (!isset($data['general_attributes']) || !is_array($data['general_attributes'])) {
            return;
        }

        $keys = [];

        foreach ($data['general_attributes'] as $index => $item) {
            $key = array_key_first($item);

            if (!$this->isValidAttributeKey($key)) {
                $validator->errors()->add("ویژگی عمومی.{$index}", "کلید ویژگی عمومی.{$index} باید عدد معتبر از جدول ویژگی ها باشد.");
                continue;
            }

            if (!$this->isGeneralAttribute($key)) {
                $validator->errors()->add("ویژگی عمومی.{$index}", "کلید {$key} یک ویژگی عمومی نیست و نمی‌تواند در ویژگی عمومی استفاده شود.");
                continue;
            }

            if (in_array($key, $keys)) {
                $validator->errors()->add("ویژگی عمومی.{$index}", "کلید {$key} در ویژگی عمومی.{$index} تکراری است.");
                continue;
            }

            $keys[] = $key;
        }
    }

    private function validateSpecificationAttributesFromCache($validator, array $data): void
    {
        if (!isset($data['specification_attributes']) || !is_array($data['specification_attributes'])) {
            return;
        }

        $values = [];

        foreach ($data['specification_attributes'] as $index => $item) {
            $key = array_key_first($item);
            $value = array_values($item)[0];

            if (!$this->isValidAttributeKey($key)) {
                $validator->errors()->add("ویژگی سریالی.{$index}", "کلید ویژگی سریالی.{$index} باید عدد معتبر از جدول ویژگی ها باشد.");
                continue;
            }

            if ($this->isGeneralAttribute($key)) {
                $validator->errors()->add("ویژگی سریالی.{$index}", "کلید {$key} یک ویژگی عمومی است و نمی‌تواند در ویژگی سریالی استفاده شود.");
                continue;
            }

            if (in_array($value, $values)) {
                $validator->errors()->add("ویژگی سریالی.{$index}", "مقدار {$value} در ویژگی سریالی.{$index} تکراری است.");
                continue;
            }

            $values[] = $value;
        }
    }
}
