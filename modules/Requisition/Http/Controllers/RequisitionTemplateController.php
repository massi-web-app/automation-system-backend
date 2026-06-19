<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Models\RequisitionTemplate;
use Modules\Requisition\Contracts\Template\TemplateService;
use Modules\Requisition\Http\Requests\Template\StoreRequest;
use Modules\Requisition\Http\Requests\Template\StatusRequest;
use Modules\Requisition\Http\Requests\Template\UpdateRequest;
use Modules\Requisition\Actions\RequisitionTemplate\DestroyAction;
use Modules\Requisition\Http\Resources\Template\TemplateBasicResource;
use Modules\Requisition\Http\Resources\Template\TemplateDetailResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepDetailResource;

class RequisitionTemplateController extends BaseController
{
    public function __construct(
        protected TemplateService $service
    ) {}

    public function index(StatusRequest $request)
    {
        $status = $request->validated('status');

        $templates = $this->service->getAll($status);

        return $this->success(
            TemplateDetailResource::collection($templates)
        );
    }

    public function show(RequisitionTemplate $template)
    {
        $template->load('requisitionType');

        return $this->success(
            new TemplateDetailResource($template)
        );
    }

    public function store(StoreRequest $request)
    {

        $template = $this->service->create($request->validated());

        return $this->success(
            new TemplateBasicResource($template),
            'create requisition template success',
            code: 201
        );
    }

    public function update(UpdateRequest $request, RequisitionTemplate $template)
    {
        $this->service->update($template, $request->validated());

        return $this->success(
            new TemplateBasicResource($template),
            'update requisition template successful'
        );
    }

    public function indexByType(StatusRequest $request, $requisitionType)
    {

        $status = $request->validated('status');

        $templates = $this->service->getByType($requisitionType, $status);

        return $this->success(
            TemplateDetailResource::collection($templates)
        );
    }

    public function indexSteps(RequisitionTemplate $template)
    {
        $requisitionSteps = $template
            ->steps()
            ->withApprover()
            ->with('strategy')
            ->get();

        return $this->success(
            StepDetailResource::collection($requisitionSteps)
        );
    }

    public function destroy(RequisitionTemplate $template, DestroyAction $action)
    {

        $action->execute($template);

        return $this->success(
            null,
            'delete successful'
        );
    }
}
