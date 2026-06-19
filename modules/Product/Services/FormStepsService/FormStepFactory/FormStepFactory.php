<?php

namespace Modules\Product\Services\FormStepsService\FormStepFactory;

use Modules\Product\Services\FormStepsService\Contracts\FormStepsInterface;
use Modules\Product\Services\FormStepsService\FormStepsServices\ProductAttributeStepService;
use Modules\Product\Services\FormStepsService\FormStepsServices\ProductBatchesStepService;
use Modules\Product\Services\FormStepsService\FormStepsServices\ProductRegistrationStepService;
use Modules\Product\Services\FormStepsService\FormStepsServices\ProductUnitsStepService;

class FormStepFactory
{

    private array $stepClasses = [
        'product_registration' => ProductRegistrationStepService::class,
        'product_units' => ProductUnitsStepService::class,
        'product_batches' => ProductBatchesStepService::class,
        'product_attributes'=>ProductAttributeStepService::class,
    ];

    private array $stepOrder = [
        'product_registration',
        'product_units',
        'product_batches',
        'product_attributes'
    ];


    private array $stepLabels = [
        'product_registration' => 'ثبت اطلاعات اولیه کالا',
        'product_units' => 'ثبت واحد های کالا',
        'product_batches' => 'ثبت موجودی کالا',
        'product_attributes' => 'ثبت ویژگی های کالا',
    ];


    public function createStep(string $stepName): FormStepsInterface
    {
        if (!isset($this->stepClasses[$stepName])) {
            throw new \InvalidArgumentException("Unknown step: {$stepName}");
        }

        return app($this->stepClasses[$stepName]);
    }

    public function getStepOrder(): array
    {
        return $this->stepOrder;
    }

    public function getStepOrderByName(string $stepName): ?string
    {
        return in_array($stepName, $this->stepOrder) ? $this->stepOrder[$stepName] : null;
    }


    public function getStepIndex(string $stepName): int
    {
        $index = array_search($stepName, $this->stepOrder);
        return $index === false ? $index + 1 : 0;
    }

    public function getStepByIndex(int $index): ?string
    {
        return $this->stepOrder[$index - 1] ?? null;
    }

    public function getTotalSteps(): int
    {
        return count($this->stepOrder);
    }

    public function getStepLabel(string $stepName): string
    {
        return $this->stepLabels[$stepName] ?? $stepName;
    }

    public function getAllStepsWithLabels(): array
    {
        $steps = [];

        foreach ($this->stepOrder as $index => $stepName) {
            $steps[] = [
                'name' => $stepName,
                'label' => $this->getStepLabel($stepName),
                'index' => $index + 1,
            ];
        }

        return $steps;

    }

    public function getNextStep(string $currentStep): ?string
    {
        $currentStepIndex = array_search($currentStep, $this->stepOrder);

        if ($currentStepIndex === false) {
            return null;
        }

        return $this->stepOrder[$currentStepIndex + 1] ?? null;
    }

    public function getPreviousStep(string $currentStep): ?string
    {
        $currentStepIndex = array_search($currentStep, $this->stepOrder);
        if ($currentStepIndex === false || $currentStepIndex === 0) {
            return null;
        }

        return $this->stepOrder[$currentStepIndex - 1];
    }

    public function isValidStep(string $stepName): bool
    {
        return in_array($stepName, $this->stepOrder);
    }

    public function isFirstStep(string $stepName): bool
    {
        return $this->stepOrder[0] === $stepName;
    }

    public function isLastStep(string $stepName): bool
    {
        return end($this->stepOrder) === $stepName;
    }


    public function registerOrder(string $name, string $class, string $label, ?string $after = null): void
    {
        $this->stepClasses[$name] = $class;
        $this->stepLabels[$name] = $label;
        if ($after !== null) {
            $this->stepOrder[] = $name;
        }else{
            $afterIndex = array_search($after, $this->stepOrder);
            if ($afterIndex !== false) {
                array_splice($this->stepOrder, $afterIndex + 1, 0, $name);
            } else {
                $this->stepOrder[] = $name;
            }
        }
    }

    public function removeStep(string $stepName): void
    {
        unset($this->stepClasses[$stepName]);
        unset($this->stepLabels[$stepName]);

        $index = array_search($stepName, $this->stepOrder);
        if ($index !== false) {
            array_splice($this->stepOrder, $index, 1);
        }
    }

    public function reorderSteps(array $newOrder): void
    {
        $missing = array_diff($this->stepOrder, $newOrder);
        $extra = array_diff($newOrder, $this->stepOrder);

        if (!empty($missing) || !empty($extra)) {
            throw new \InvalidArgumentException("Invalid step order. Missing or extra steps detected.");
        }

        $this->stepOrder = $newOrder;
    }

}
