<?php

namespace Modules\SimCharge\Http\Resources\Report;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SimCharge\Http\Resources\User\UserResource;
use Modules\SimCharge\Http\Resources\Requisition\RequisitionResource;

class ReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'reported_by' => $this->resolveReportedBy(),
            'description' => $this->description,

            'charge_requisition' => new RequisitionResource($this->whenLoaded('chargeRequisition')),

            'created_at' => $this->created_at_timestamp_ms,
        ];
    }

    private function resolveReportedBy()
    {
        return $this->whenLoaded(
            'reportedBy',
            fn() => new UserResource($this->reportedBy),
            $this->reported_by
        );
    }
}
