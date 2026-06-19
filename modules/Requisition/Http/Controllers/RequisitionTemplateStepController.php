<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Support\Arr;
use Illuminate\Http\JsonResponse;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Models\RequisitionTemplate;
use Modules\Requisition\Models\RequisitionTemplateStep;
use Modules\Requisition\Actions\TemplateStep\UpdateAction;
use Modules\Requisition\Contracts\Template\TemplateService;
use Modules\Requisition\Http\Requests\TemplateStep\StoreRequest;
use Modules\Requisition\Http\Requests\TemplateStep\AttachRequest;
use Modules\Requisition\Http\Requests\TemplateStep\DetachRequest;
use Modules\Requisition\Http\Requests\TemplateStep\UpdateRequest;
use Modules\Requisition\Service\RequisitionStep\RequisitionStepService;
use Modules\Requisition\Http\Resources\TemplateStep\TemplateStepResource;
use Modules\Requisition\Http\Resources\RequisitionAction\ActionDetailResource;

class RequisitionTemplateStepController extends BaseController
{

    public function __construct(
        protected RequisitionStepService $stepService,
        protected TemplateService $templateService,
    ) {}

    public function store(StoreRequest $request): JsonResponse
    {
        $validator = $this->stepService->getValidatorService(
            $request->validated('assignment_strategy_id')
        );

        $data = $validator->validate($request->validatedData());
        $attributes = $request->pivotAttribute();
        Arr::forget($data, array_keys($attributes));

        $this->stepService->storeAndAttach(
            $data,
            Arr::pull($data, 'requisition_template_id'),
            $attributes
        );

        return $this->success(
            null,
            'create requisition template step success',
            201
        );
    }

    public function attach(RequisitionTemplate $template, AttachRequest $request): JsonResponse
    {
        $template->steps()
            ->attach(
                $request->validated('requisition_step_id'),
                $request->pivotAttribute()
            );

        return $this->success(
            null,
            'attach requisition_template to requisition_step success',
        );
    }

    public function update(RequisitionTemplateStep $templateStep, UpdateRequest $request, UpdateAction $action): JsonResponse
    {
        $action->execute($templateStep, $request->validated());

        return $this->success(
            null,
            'update successful'
        );
    }

    public function detach(RequisitionTemplateStep $templateStep, DetachRequest $request): JsonResponse
    {
        $templateStep->delete();

        return $this->success(
            null,
            'detach requisition_template in requisition_step success',
        );
    }

    public function show(RequisitionTemplateStep $templateStep): JsonResponse
    {
        return $this->success(new TemplateStepResource(
            $templateStep->load('step')
        ));
    }

    public function actions(RequisitionTemplateStep $templateStep): JsonResponse
    {
        $actions = $templateStep->actions;

        return $this->success(
            ActionDetailResource::collection($actions)
        );
    }
}
