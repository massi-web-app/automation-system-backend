<?php

namespace Modules\Product\Services\FormStepsService\Contracts;

interface FormStepsInterface
{
    public function getStepName(): string;
    public function getValidationRules(): array;

    public function validate(array $data): array;

    public function process(array $validateData, array $allStepData = []): array;

    public function isRequired(): bool;
}
