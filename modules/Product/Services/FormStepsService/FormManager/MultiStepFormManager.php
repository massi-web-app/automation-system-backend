<?php

namespace Modules\Product\Services\FormStepsService\FormManager;

use Modules\Product\Services\FormSessionService\FormSessionService;
use Modules\Product\Services\FormStepsService\FormStepFactory\FormStepFactory;
use Modules\Product\Services\ProductService\ProductRegistrationService;

class MultiStepFormManager
{
    private FormStepFactory $formStepFactory;

    private FormSessionService $formSessionService;

    private ProductRegistrationService $productRegistrationService;

    private string $formType;

    public function __construct(FormStepFactory            $formStepFactory, FormSessionService $formSessionService,
                                ProductRegistrationService $productRegistrationService,
                                string                     $formType = 'product_entry')
    {
        $this->formStepFactory = $formStepFactory;
        $this->formSessionService = $formSessionService;
        $this->productRegistrationService = $productRegistrationService;
        $this->formType = $formType;
    }

    public function getCurrentStepInfo(string $sessionId): array
    {
        $session = $this->formSessionService->find($sessionId, $this->formType);

        $currentStepName = $session ? $session->current_step : $this->formStepFactory->getStepOrder()[0];

        $allData = $session ? $session->data : [];

        $allSteps = $this->formStepFactory->getAllStepsWithLabels();

        return [
            'current_step' => $currentStepName,
            'step_label' => $this->formStepFactory->getStepLabel($currentStepName),
            'step_index' => $this->formStepFactory->getStepIndex($currentStepName),
            'total_steps' => $this->formStepFactory->getTotalSteps(),
            'all_steps' => $allSteps,
            'data' => $allData,
            'can_go_back' => !$this->formStepFactory->isFirstStep($currentStepName),
            'can_go_forward' => !$this->formStepFactory->isLastStep($currentStepName),
            'is_last_step' => $this->formStepFactory->isLastStep($currentStepName),
            'next_step' => $this->formStepFactory->getNextStep($currentStepName),
            'previous_step' => $this->formStepFactory->getPreviousStep($currentStepName)
        ];
    }

    public function processCurrentStep(string $sessionId, array $inputData): array
    {
        $stepInfo = $this->getCurrentStepInfo($sessionId);



        $step = $this->formStepFactory->createStep($stepInfo['current_step']);

        //validation the step
        $validatedData = $step->validate($inputData);

        //process the step
        $processResult = $step->process($validatedData, $stepInfo['data']);

        $updatedData = $stepInfo['data'];

        $updatedData[$step->getStepName()] = $processResult['storage_data'];

        $nextStepName = $this->formStepFactory->getNextStep($stepInfo['current_step']);


        $this->formSessionService->save($sessionId, $this->formType, $nextStepName ?? $stepInfo['current_step'], $updatedData);

        return [
            'step_completed' => $step->getStepName(),
            'step_completed_label' => $this->formStepFactory->getStepLabel($step->getStepName()),
            'processed_data' => $processResult,
            'next_step' => $nextStepName,
            'next_step_label' => $nextStepName ? $this->formStepFactory->getStepLabel($nextStepName) : null,
            'is_form_complete' => $nextStepName === null,
            'all_data' => $updatedData
        ];

    }

    public function goToStep(string $sessionId, string $targetStep): array
    {
        if (!$this->formStepFactory->isValidStep($targetStep)) {
            throw new \InvalidArgumentException("Invalid step name: {$targetStep}");
        }

        $session = $this->formSessionService->find($sessionId, $this->formType);

        if (!$session) {
            $firstStep = $this->formStepFactory->getStepOrder()[0];
            if ($targetStep !== $firstStep) {
                throw new \RuntimeException("No active session found. Please start from step '{$firstStep}'.");
            }

            $this->formSessionService->save($sessionId, $this->formType, $targetStep, []);
        }else{
            $currentStepIndex = $this->formStepFactory->getStepIndex($session->current_step);
            $targetStepIndex = $this->formStepFactory->getStepIndex($targetStep);


            if ($targetStepIndex > $currentStepIndex) {
                throw new \RuntimeException("Cannot skip to future steps. Complete current step first.");
            }
            $this->formSessionService->save($sessionId, $this->formType, $targetStep, $session->data);

        }

        return $this->getCurrentStepInfo($sessionId);

    }

    public function completeForm(string $sessionId): array
    {
        $session = $this->formSessionService->find($sessionId, $this->formType);

        if (!$session) {
            throw new \RuntimeException("No active session found");
        }

        $allSteps=$this->formStepFactory->getStepOrder();

        $lastStep = end($allSteps);


        if ($session->current_step !== $lastStep) {
            throw new \RuntimeException("Form is not complete yet");
        }

        $this->validateAllSteps($session->data);

        // ایجاد محصول و batch
        $result = $this->productRegistrationService->createFromData($session->data);

        // حذف session
        $this->formSessionService->delete($sessionId, $this->formType);

        return [
            'success' => true,
            'message' => 'Product and batch created successfully',
            'data' => $result
        ];
    }

    public function resetForm(string $sessionId): void
    {
        $this->formSessionService->delete($sessionId, $this->formType);
    }

    public function getStepValidationRules(string $stepName): array
    {
        if (!$this->formStepFactory->isValidStep($stepName)) {
            return [];
        }

        $step = $this->formStepFactory->createStep($stepName);
        return $step->getValidationRules();
    }

    private function validateAllSteps(array $allStepData): void
    {
        foreach ($this->formStepFactory->getStepOrder() as $stepName) {
            if (!isset($allStepData[$stepName])) {
                throw new \RuntimeException("داده‌های مرحله {$stepName} یافت نشد");
            }

            $step = $this->formStepFactory->createStep($stepName);

            if ($stepName === 'product_attributes') {
                $dataToValidate = $allStepData[$stepName];
                $dataToValidate['product_category_id'] = $allStepData['product_registration']['product_category_id'];
                $step->validate($dataToValidate);
            } else {
                $step->validate($allStepData[$stepName]);
            }
        }

    }
}
