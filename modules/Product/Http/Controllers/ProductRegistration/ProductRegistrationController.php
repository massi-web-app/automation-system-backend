<?php

namespace Modules\Product\Http\Controllers\ProductRegistration;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Services\FormStepsService\FormManager\MultiStepFormManager;
use Throwable;

final class ProductRegistrationController extends BaseController
{

    public function __construct(protected MultiStepFormManager $formManager) {}

    private function getSessionId(Request $request): string
    {
        $user = $request->user();
        $deviceId = $request->header('X-Device-ID') ?? 'default';
        return "user_{$user->id}_device_{$deviceId}";
    }

    public function showForm(Request $request): JsonResponse
    {
        try {

            $sessionId = $this->getSessionId($request);

            $stepInfo = $this->formManager->getCurrentStepInfo($sessionId);

            return $this->success([
                'success' => true,
                "session_id" => $sessionId,
                'step_info' => $stepInfo,
                'validation_rules' => $this->formManager->getStepValidationRules($stepInfo['current_step'])
            ], 'list of show steps');
        } catch (Throwable $e) {
            return $this->error($e->getMessage());
        }
    }


    public function processStep(Request $request): JsonResponse
    {

        $sessionId = $this->getSessionId($request);

        $result = $this->formManager->processCurrentStep($sessionId, $request->all());

        if ($result['is_form_complete']) {
            $completionResult = $this->formManager->completeForm($sessionId);
            return $this->success([
                'success' => true,
                'form_completed' => true,
                'result' => $completionResult
            ]);
        }

        return $this->success([
            'success' => true,
            'form_completed' => false,
            'result' => $result
        ]);
    }

    public function goToStep(Request $request, string $step): JsonResponse
    {
        try {

            $sessionId = $this->getSessionId($request);

            $resultStep = $this->formManager->gotoStep($sessionId, $step);

            return $this->success([
                'success' => true,
                'step_info' => $resultStep
            ]);
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    public function resetForm(Request $request): JsonResponse
    {

        try {

            $sessionId = $this->getSessionId($request);

            $this->formManager->resetForm($sessionId);

            return $this->success([
                'success' => true,
            ], 'Form reset successfully');
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }
}
