<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Modules\Product\Services\FormStepsService\Contracts\FormStepsInterface;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\ProductAttributeValidator;
use Modules\Product\Services\FormStepsService\FormStepsServices\ValidationAttributes\Traits\ValidationProductAttributeGlobalTrait;
use Modules\Product\TransformerData\StepsData\ProductAttributeStepData;

class ProductAttributeStepService implements FormStepsInterface
{
    use ValidationProductAttributeGlobalTrait;

    public function getStepName(): string
    {
        return 'product_attributes';
    }

    public function getValidationRules(): array
    {
        return [
            'general_attributes' => ["nullable", "array"],
            // "general_attributes.*" => ["required", "array", "size:1"],
            'specification_attributes' => ["required_without:general_attributes", "array"],
            "specification_attributes.*" => ["required", "array"],
        ];
    }

    public function validate(array $data): array
    {
        $validator = Validator::make($data, $this->getValidationRules(), $this->getMessages());

        // $validator->after(function ($validator) use ($data) {
        //     $this->validateWithCache($validator, $data);
        // });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }


    /**
     * @throws ValidationException
     */
    public function process(array $validateData, array $allStepData = []): array
    {

        $validateData['general_attributes'] = $this->filterEmpty(
            Arr::get($validateData, 'general_attributes', [])
        );

        $validateData['specification_attributes'] = $this->filterEmpty(
            Arr::get($validateData, 'specification_attributes', [])
        );

        $validator = app(ProductAttributeValidator::class);
        $validateData = $validator->validate($validateData, $allStepData);

        $prepareData = $this->uploadImageIfExists($validateData);

        $product_attribute_data = ProductAttributeStepData::fromArray($prepareData);

        return [
            'step_data' => $product_attribute_data,
            'storage_data' => $prepareData
        ];
    }

    public function getMessages(): array
    {
        return [
            "specification_attributes.required_without" => "نمیتوان سند خالی ثبت نمود"
        ];
    }

    public function isRequired(): bool
    {
        return true;
    }

    private function uploadImageIfExists(array $data)
    {
        $uploadedFiles = [];

        try {
            foreach ($data['general_attributes'] as $attrId => $value) {
                if (! $value instanceof UploadedFile) continue;

                $path = $value->store('', 'image_attributes');
                $uploadedFiles[$attrId] = $path;
                $data['general_attributes'][$attrId] = $path;
            }

            foreach ($data['specification_attributes'] as $attrId => $items) {
                if (! Arr::first($items) instanceof UploadedFile) continue;

                foreach ($items as $index => $file) {
                    $path = $file->store('', 'image_attributes');
                    $uploadedFiles[$attrId . '.' . $index] = $path;
                    $data['specification_attributes'][$attrId][$index] = $path;
                }
            }

            return $data;
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $path) {
                Storage::disk('image_attributes')->delete($path);
            }

            Log::error('Upload failed, rollback executed', [
                'uploaded_files' => $uploadedFiles,
                'error' => $e->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'files' => ['آپلود فایل با شکست مواجهه شد']
            ]);
        }
    }

    private function filterEmpty(array $data): array
    {
        return array_filter(
            array_map(
                function ($item) {
                    if (is_array($item)) {
                        $item = $this->filterEmpty($item);
                        return !empty($item) ? $item : null;
                    }

                    if (blank($item)) return null;

                    return $item;
                },
                $data
            ),
            function ($value) {
                return !is_null($value);
            }
        );
    }
}
