<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Modules\Requisition\Constants\TemplateStepConst;
use Modules\Requisition\Database\Factories\RequisitionStepFactory;

class RequisitionStep extends Model
{
    //region model config
    use HasFactory, SoftDeletes;

    protected $table = 'requisition_steps';

    protected $fillable = [
        'title',
        'approver_id',
        'approver_type',
        'assignment_strategy_id',
    ];
    //endregion


    //region model factory
    protected static function newFactory()
    {
        return RequisitionStepFactory::new();
    }
    //endregion model factory

    public function strategyCode(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->strategy?->code,
        );
    }

    public function titleStrategy(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->strategy?->title,
        );
    }

    //region relation 
    public function templates(): BelongsToMany
    {
        return $this->belongsToMany(
            RequisitionTemplate::class,
            TemplateStepConst::TABLE,
            TemplateStepConst::STEP_ID,
            TemplateStepConst::TEMPLATE_ID
        )
            ->withPivot(
                [
                    'id',
                    'step_order',
                    'is_active',
                    'skip_self_approval',
                    'signature_required',
                    'receipt_required',
                    'quote_form_required',
                ]
            )
            ->orderByPivot('step_order');
    }

    public function templateSteps(): HasMany
    {
        return $this->hasMany(RequisitionTemplateStep::class, 'requisition_step_id');
    }

    public function strategy(): BelongsTo
    {
        return $this->belongsTo(AssignmentStrategy::class, 'assignment_strategy_id');
    }

    public function approver(): MorphTo
    {
        return $this->morphTo()->morphWith([
            config('user_module.user_model') => ['colleague'],
        ]);
    }

    public function flows(): HasManyThrough
    {
        return $this->hasManyThrough(
            RequisitionFlow::class,
            RequisitionTemplateStep::class,
            'requisition_step_id',
            'template_step_id',
            'id',
            'id'
        );
    }

    public function actions(): HasManyThrough
    {
        return $this->hasManyThrough(
            RequisitionAction::class,
            RequisitionStepAction::class,
            'requisition_step_id',
            'id',
            'id',
            'requisition_action_id'
        )->distinct();
    }

    public function stepActions(): HasMany
    {
        return $this->hasMany(
            RequisitionStepAction::class,
            'requisition_step_id'
        );
    }

    //endregion relation

    public function scopeWithApprover(Builder $query): void
    {
        $query->with([
            'approver' =>  function (MorphTo $morphTo) {
                $morphTo->morphWith([
                    config('user_module.user_model') => ['colleague'],
                ]);
            }
        ]);
    }

    public function isDynamic(): bool
    {
        return $this->strategyCode === 'selected_user_from_role';
    }

    public function getStepOrder()
    {
        return $this->pivot?->step_order;
    }

    public function getTemplateStep()
    {
        return $this->pivot;
    }

    public function isSkipSelf(): ?bool
    {
        return $this->pivot?->skip_self_approval;
    }

    public function getPivotId()
    {
        return $this->pivot?->id;
    }
}
