<?php

namespace Modules\Requisition\Http\Resources\Inbox;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\Inbox\UserResource;
use Modules\Requisition\Http\Resources\Template\TemplateBasicResource;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;
use Modules\Requisition\Http\Resources\RequisitionFile\BasicFileResource;
use Modules\Requisition\Http\Resources\TemplateStep\TemplateStepBasicResource;
use Modules\Requisition\Http\Resources\Requisition\RequisitionWithUserResource;
use Modules\Requisition\Http\Resources\RequisitionAction\ActionWithCodeResource;

class MyInboxResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            $this->whenLoaded('requisition', function () {
                return $this->merge(new RequisitionWithUserResource($this->requisition));
            }),

            'requisition_flow_id' => $this->id,
            'is_signed' => (bool) $this->is_signed,
            'review_state' => $this->review_state,

            'template' => new TemplateBasicResource($this->whenLoaded('template')),

            'actions' => $this->when(
                $this->relationLoaded('step') && $this->step?->relationLoaded('actions'),
                fn() => ActionWithCodeResource::collection($this->step->actions)
            ),

            'template_step' => new TemplateStepBasicResource(
                $this->whenLoaded('templateStep')
            ),

            'files' => BasicFileResource::collection($this->whenLoaded('requesterFiles')),

            'allowed_users_for_next_step' => UserResource::collection($this->allowedUserForNextStep())
        ];
    }

    private function allowedUserForNextStep()
    {
        $flowService = app(RequisitionFlowService::class);

        return $flowService->getAllowedUsersForNextStep(
            $this->templateStep->requisition_template_id,
            $this->template_step_id
        );
    }
}
