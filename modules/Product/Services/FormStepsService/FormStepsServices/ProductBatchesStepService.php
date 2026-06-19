<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Modules\Product\Services\FormStepsService\Contracts\FormStepsInterface;
use Modules\Product\TransformerData\StepsData\ProductBatchesStepData;

class ProductBatchesStepService implements FormStepsInterface
{

    public function getStepName(): string
    {
        return 'product_batches';
    }

    public function getValidationRules(): array
    {
        return [
            'quantity' => 'required|numeric|min:0.01',
            'entry_date' => 'required'
        ];
    }

    public function validate(array $data): array
    {
        $validator = Validator::make($data, $this->getValidationRules());

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    public function process(array $validateData, array $allStepData = []): array
    {
        $product_batches_data = ProductBatchesStepData::fromArray($validateData);

        return [
            'step_data' => $product_batches_data,
            'preview' => [
                'quantity' => $product_batches_data->quantity,
            ],
            'storage_data' => $validateData
        ];
    }

    public function isRequired(): bool
    {
        return true;
    }
}
