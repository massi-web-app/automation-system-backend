<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices;


use Illuminate\Support\Arr;
use Modules\Product\Models\Unit;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Modules\Product\TransformerData\StepsData\ProductUnitsStepData;
use Modules\Product\Services\FormStepsService\Contracts\FormStepsInterface;

class ProductUnitsStepService implements FormStepsInterface
{
    public function getStepName(): string
    {
        return 'product_units';
    }

    public function getValidationRules(): array
    {
        return [
            'product_units' => 'required|array|min:1',
            'product_units.*.unit_id' => 'required|exists:units,id',
            'product_units.*.is_base_unit' => 'required|boolean',
            'product_units.*.conversion_to_base' => 'required|numeric|min:0.0001'
        ];
    }

    public function validate(array $data): array
    {
        $validator = Validator::make($data, $this->getValidationRules());

        $validator->after(function ($validator) use ($data) {
            if (isset($data['product_units'])) {
                $hasBaseUnit = false;
                $baseUnitCount = 0;
                $unitIds = [];

                foreach ($data['product_units'] as $index => $unit) {
                    if ($unit['is_base_unit'] === true) {
                        $hasBaseUnit = true;
                        $baseUnitCount++;

                        if (isset($unit['conversion_to_base']) && $unit['conversion_to_base'] != 1) {
                            $validator->getMessageBag()->add("product_units.{$index}.conversion_to_base", 'ضریب تبدیل واحد اصلی باید برابر 1 باشد.');
                        }
                    } else {
                        if (isset($unit['conversion_to_base']) && $unit['conversion_to_base'] == 1) {
                            $validator->getMessageBag()->add("product_units.{$index}.conversion_to_base", 'فقط واحد اصلی می‌تواند ضریب تبدیل 1 داشته باشد.');
                        }
                    }

                    if (in_array($unit['unit_id'], $unitIds)) {
                        $validator->getMessageBag()->add("product_units.{$index}.unit_id", 'واحد تکراری است. هر واحد فقط یک بار قابل انتخاب است.');
                    } else {
                        $unitIds[] = $unit['unit_id'];
                    }
                }

                if (!$hasBaseUnit) {
                    $validator->getMessageBag()->add('product_units', 'حداقل یک واحد اصلی باید انتخاب شود.');
                }

                if ($baseUnitCount > 1) {
                    $validator->getMessageBag()->add('product_units', 'فقط یک واحد می‌تواند به عنوان واحد اصلی انتخاب شود.');
                }
            }
        });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validatedData = $validator->validated();

        $unitIds = array_column($validatedData['product_units'], 'unit_id');
        $units = Unit::whereIn('id', $unitIds)->select('id', 'name', 'symbol')->get()->keyBy('id');

        foreach ($validatedData['product_units'] as $index => &$unit) {
            $unitModel = $units[$unit['unit_id']] ?? null;
            if ($unitModel) {
                $unit['unit_name'] = $unitModel->name;
                $unit['unit_symbol'] = $unitModel->symbol;
            }
        }

        return $validatedData;
    }

    public function process(array $validateData, array $allStepData = []): array
    {
        if ($this->hasProductId($allStepData)) {
            $this->validateUnitBase($validateData, $allStepData);
        }

        $productUnitsStepData = ProductUnitsStepData::formArray($validateData);

        // Extract unique unit IDs to avoid duplicate queries
        $unitIds = array_unique(array_column($productUnitsStepData->product_units_list, 'unit_id'));

        // Single optimized query with only needed columns
        $units = Unit::query()
            ->whereIn('id', $unitIds)
            ->select(['id', 'name', 'symbol'])
            ->get()
            ->keyBy('id'); // Key by ID for O(1) lookup instead of O(n) firstWhere

        $processedUnits = [];
        $baseUnit = null;
        $unitsLookup = [];

        // اضافه کردن نام واحد به productUnitsStepData
        foreach ($productUnitsStepData->product_units_list as $index => $unitData) {
            $unit = $units[$unitData['unit_id']]; // Direct array access instead of firstWhere

            // اضافه کردن نام و سمبل واحد به productUnitsStepData
            $productUnitsStepData->product_units_list[$index]['unit_name'] = $unit->name;
            $productUnitsStepData->product_units_list[$index]['unit_symbol'] = $unit->symbol;

            $processedUnitData = [
                'unit_id' => $unitData['unit_id'],
                'unit_name' => $unit->name,
                'unit_symbol' => $unit->symbol,
                'is_base_unit' => $unitData['is_base_unit'],
            ];

            $processedUnits[] = $processedUnitData;
            $unitsLookup[$unitData['unit_id']] = $processedUnitData;

            // Set base unit for easy access
            if ($unitData['is_base_unit']) {
                $baseUnit = $processedUnitData;
            }
        }

        // Pre-calculate arrays to avoid multiple array_column calls
        $unitsCount = count($processedUnits);
        $unitsList = [];
        $unitsSymbols = [];

        foreach ($processedUnits as $unit) {
            $unitsList[] = $unit['unit_name'];
            $unitsSymbols[] = $unit['unit_symbol'];
        }

        return [
            'step_data' => $productUnitsStepData,
            'product_unit_list' => $processedUnits,
            'units_lookup' => $unitsLookup,
            'base_unit' => $baseUnit,
            'base_unit_id' => $baseUnit['unit_id'] ?? null,
            'units_count' => $unitsCount,
            'unit_ids' => $unitIds,
            'has_multiple_units' => $unitsCount > 1,
            'preview' => [
                'total_units' => $unitsCount,
                'base_unit_name' => $baseUnit['unit_name'] ?? 'نامشخص',
                'base_unit_symbol' => $baseUnit['unit_symbol'] ?? '',
                'units_list' => $unitsList,
                'units_symbols' => $unitsSymbols
            ],
            'storage_data' => $validateData
        ];
    }

    public function isRequired(): bool
    {
        return true;
    }

    private function hasProductId(array $data): bool
    {
        return Arr::has($data, 'product_registration.product_id');
    }

    private function validateUnitBase(array $validateData, array $allStepData)
    {
        $unit = Arr::first(
            $validateData['product_units'],
            fn($unit) => $unit['is_base_unit']
        );

        $baseUnitId = data_get($allStepData, 'product_registration.base_unit_id');

        if ($unit['unit_id'] == $baseUnitId) return;

        throw ValidationException::withMessages([
            'واحد پایه' => "مقدار واحد پایه برای این محصول درست نیست"
        ]);
    }
}
