<?php

namespace Modules\Requisition\Models;


use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Modules\Requisition\Models\Requisition;

class RequisitionTemplateStep extends Pivot
{

    protected $table = 'requisition_template_steps';

    protected $fillable = [
        'requisition_template_id',
        'requisition_step_id',
        'step_order',
        'skip_self_approval',
        'is_active',
        'signature_required',
        'receipt_required',
        'quote_form_required',
    ];

    public function step(): BelongsTo
    {
        return $this->belongsTo(RequisitionStep::class, 'requisition_step_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(RequisitionTemplate::class, 'requisition_template_id');
    }

    public function flows(): HasMany
    {
        return $this->hasMany(RequisitionFlow::class, 'template_step_id');
    }

    public function activeRequisitions(): HasManyThrough
    {
        return $this->HasManyThrough(
            Requisition::class,
            RequisitionFlow::class,
            'template_step_id',
            'id',
            'id',
            'requisition_id',
        )
            ->whereNull('requisition_action_id');
    }

    public function actions(): HasManyThrough
    {
        return $this->hasManyThrough(
            RequisitionAction::class,
            RequisitionStepAction::class,
            'requisition_template_id',
            'id',
            'requisition_template_id',
            'requisition_action_id'
        )->where('requisition_step_actions.requisition_step_id', $this->requisition_step_id);
    }

    public function hasFlowOpen(): bool
    {
        return $this->flows->hasOpen();
    }

    public function firstActiveRequisitionNumber(): ?string
    {
        return $this->activeRequisitions()->first()->request_number;
    }
}
