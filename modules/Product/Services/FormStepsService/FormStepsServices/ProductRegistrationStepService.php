<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductCategory;
use Modules\Product\Services\FormStepsService\Contracts\FormStepsInterface;
use Modules\Product\TransformerData\StepsData\ProductRegistrationStepData;

class ProductRegistrationStepService implements FormStepsInterface
{

    public function getStepName(): string
    {
        return 'product_registration';
    }

    public function getValidationRules(): array
    {
        return [
            'product_category_id' => 'required_without:product_id|exists:product_categories,id',
            'title' => ['required_without:product_id', 'max:255', Rule::unique('products')->withoutTrashed()],
            'min_stock_alert' => 'required_without:product_id|integer|min:0',
            'product_id' => 'required_without_all: product_category_id,title,min_stock_alert|exists:products,id'
        ];
    }

    public function validate(array $data): array
    {
        $validator = Validator::make($data, $this->getValidationRules());

        if ($validator->fails()) {
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        $data = $validator->safe()->collect();

        if ($data->has('product_id')) {
            $this->addExtraData($data);
        }

        return $data->toArray();
    }

    public function process(array $validateData, array $allStepData = []): array
    {
        $product_registration_step_data = ProductRegistrationStepData::formArray($validateData);

        $productCategory = ProductCategory::query()->find($product_registration_step_data->product_category_id);

        return [
            'step_data' => $product_registration_step_data,
            'category' => $productCategory,
            'preview' => [
                'title' => $productCategory->title,
                'category_name' => $productCategory->title,
                'min_stock_alert' => $productCategory->min_stock_alert,
            ],
            'storage_data' => $validateData
        ];
    }

    public function isRequired(): bool
    {
        return true;
    }

    private function getProduct($productId): Model
    {
        return Product::find($productId);
    }

    private function addExtraData(Collection &$data)
    {
        $product = $this->getProduct($data->get('product_id'));

        $data->put(
            'product_category_id',
            $product->product_category_id
        );

        $data->put('base_unit_id', $product->baseUnit->id);
        $data->put('base_unit_name', $product->baseUnit->name);
        $data->put('base_unit_symbol', $product->baseUnit->symbol);
        $data->put('product_title', $product->title);
    }
}
