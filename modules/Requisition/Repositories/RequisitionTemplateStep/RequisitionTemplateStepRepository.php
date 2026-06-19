<?php

namespace Modules\Requisition\Repositories\RequisitionTemplateStep;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Models\RequisitionTemplateStep;
use Modules\Requisition\Repositories\AbstractRepository;

class RequisitionTemplateStepRepository extends AbstractRepository
{

    public function __construct(RequisitionTemplateStep $model)
    {
        parent::__construct($model);
    }

    public function isSignatureRequired(int $templateId, int $stepId): bool
    {
        return $this->query
            ->where('requisition_template_id', $templateId)
            ->where('requisition_step_id', $stepId)
            ->where('signature_required', true)
            ->exists();
    }

    public function isSignatureNotRequired(int $templateId, int $stepId): bool
    {
        return !$this->isSignatureRequired($templateId, $stepId);
    }

    public function isQuoteFormRequired(int $templateId, int $stepId): bool
    {
        return $this->query
            ->where('requisition_template_id', $templateId)
            ->where('requisition_step_id', $stepId)
            ->where('quote_form_required', true)
            ->exists();
    }

    public function isQuoteFormNotRequired(int $templateId, int $stepId): bool
    {
        return !$this->isQuoteFormRequired($templateId, $stepId);
    }

    public function isReceiptRequired(int $templateId, int $stepId): bool
    {
        return $this->query
            ->where('requisition_template_id', $templateId)
            ->where('requisition_step_id', $stepId)
            ->where('receipt_required', true)
            ->exists();
    }

    public function isReceiptNotRequired(int $templateId, int $stepId): bool
    {
        return !$this->isReceiptRequired($templateId, $stepId);
    }

    public function whereTemplate(int $templateId): static
    {
        $this->query->where('requisition_template_id', $templateId);
        return $this;
    }

    public function whereOrderBetween(int $start, int $end): static
    {
        $this->query->whereBetween('step_order', [$start, $end]);
        return $this;
    }

    public function incrementOrder()
    {
        $result = $this->query->increment('step_order');
        $this->newQuery();
        return $result;
    }

    public function decrementOrder()
    {
        $result = $this->query->decrement('step_order');
        $this->newQuery();
        return $result;
    }
}
