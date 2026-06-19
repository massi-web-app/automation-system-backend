<?php

namespace Modules\Requisition\Http\Resources\Inbox\Analytics;

use Illuminate\Http\Resources\Json\JsonResource;

class ForRequisitionResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'total' => $this->calcTotal(),
            'draft' =>  (int) $this->draft_count,
            'pending' => (int) $this->pending_count,
            'approved' => (int) $this->approved_count,
            'rejected' => (int) $this->rejected_count,
            'returned' => (int) $this->returned_count,
            'terminate' => (int) $this->terminate_count,
            'open' => $this->calcOpen(),
            'closed' => $this->calcClose(),
        ];
    }

    private function calcTotal(): int
    {
        return $this->draft_count +
            $this->approved_count +
            $this->rejected_count +
            $this->pending_count +
            $this->returned_count +
            $this->terminate_count;
    }

    private function calcOpen(): int
    {
        return $this->draft_count +
            $this->pending_count +
            $this->returned_count;
    }

    private function calcClose(): int
    {
        return $this->approved_count
            + $this->rejected_count
            + $this->terminate_count;
    }
}
