<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Modules\Requisition\Filters\Filterable;
use Modules\Requisition\Filters\FlowFilter;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\Requisition\Collections\FlowCollection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\CollectedBy;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

#[CollectedBy(FlowCollection::class)]
class RequisitionFlow extends Model
{
    //region model config
    use HasFactory, SoftDeletes, Filterable;

    protected $fillable = [
        'requisition_id',
        'template_step_id',
        'requisition_action_id',
        'flow_back',
        'decider_type',
        'decider_id',
        'note',
        'review_state',
        'is_signed'
    ];

    protected $defaultReplicateExcept = [
        'requisition_action_id',
        'flow_back',
        'note',
        'review_state'
    ];
    //endregion

    protected string $filterClass = FlowFilter::class;

    //region model factory
    //endregion model factory

    public function decider(): MorphTo
    {
        return $this->morphTo()->morphWith([
            config('user_module.user_model') => ['colleague'],
        ]);
    }

    public function step(): HasOneThrough
    {
        return $this->hasOneThrough(
            RequisitionStep::class,
            RequisitionTemplateStep::class,
            'id',
            'id',
            'template_step_id',
            'requisition_step_id'
        );
    }

    public function template(): HasOneThrough
    {
        return $this->hasOneThrough(
            RequisitionTemplate::class,
            RequisitionTemplateStep::class,
            'id',
            'id',
            'template_step_id',
            'requisition_template_id'
        );
    }

    public function templateWithTrashed(): HasOneThrough
    {
        return $this->hasOneThrough(
            RequisitionTemplate::class,
            RequisitionTemplateStep::class,
            'id',
            'id',
            'template_step_id',
            'requisition_template_id'
        )->withTrashed();
    }

    public function templateStep(): BelongsTo
    {
        return $this->belongsTo(RequisitionTemplateStep::class, 'template_step_id');
    }

    public function action(): BelongsTo
    {
        return $this->belongsTo(RequisitionAction::class, 'requisition_action_id');
    }

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(Requisition::class);
    }

    public function flowBack(): BelongsTo
    {
        return $this->belongsTo(self::class, 'flow_back');
    }

    public function requisitionFiles(): HasMany
    {
        return $this->hasMany(RequisitionFile::class, 'requisition_id', 'requisition_id');
    }

    public function requesterFiles(): HasMany
    {
        return $this->hasMany(RequisitionFile::class, 'requisition_id', 'requisition_id')
            ->whereNull('requisition_flow_id');
    }

    public function visibleFiles(): HasMany
    {
        return $this->hasMany(RequisitionFile::class, 'requisition_flow_id')
            ->where('is_visible_to_requester', true);
    }

    public function files(): HasMany
    {
        return $this->hasMany(RequisitionFile::class, 'requisition_flow_id');
    }

    public function flowHistory(): HasMany
    {
        return $this->hasMany(static::class, 'requisition_id', 'requisition_id')
            ->whereNotNull('requisition_action_id');
    }

    public function requester(): HasOneThrough
    {
        return $this->hasOneThrough(
            config('user_module.user_model'),
            Requisition::class,
            'id',
            'id',
            'requisition_id',
            'user_id'
        );
    }

    public function department(): HasOneThrough
    {
        return $this->hasOneThrough(
            config('department_module.department_model'),
            Requisition::class,
            'id',
            'id',
            'requisition_id',
            'department_id'
        );
    }

    public function scopeWithDecider(Builder $query): void
    {
        $query->with([
            'decider' =>  function (MorphTo $morphTo) {
                $morphTo->morphWith([
                    config('user_module.user_model') => ['colleague'],
                ]);
            }
        ]);
    }

    public function scopeActionNull(Builder $query): void
    {
        $query->whereNull('requisition_action_id');
    }

    public function scopeActioned(Builder $query): void
    {
        $query->whereNotNull('requisition_action_id');
    }

    public function scopeUserRoleDecider(Builder $query, int $userId, array $roleIds): void
    {
        $query->where(
            fn($query) => $query
                ->where(
                    fn($query1) => $query1
                        ->where('decider_type', 'user')->where('decider_id', $userId)
                )
                ->orWhere(
                    fn($query2) => $query2
                        ->where('decider_type', 'role')->whereIn('decider_id', $roleIds)
                )
        );
    }

    public function scopeUserDecider(Builder $query, int $userId): void
    {
        $query
            ->where('decider_type', 'user')
            ->where('decider_id', $userId);
    }

    public function templateId(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->template?->id
        );
    }

    public function titleAction(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->action?->title
        );
    }

    public function codeAction(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->action?->code
        );
    }

    public function noteForRequester(): Attribute
    {
        return Attribute::make(
            get: function () {
                return ($this->action?->isForRequester()) ?
                    $this->note :
                    null;
            }
        );
    }

    public function createdAtMs(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->created_at->getTimestampMs()
        );
    }

    public function updatedAtMs(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->updated_at->getTimestampMs()
        );
    }


    public function isUserDecider(): bool
    {
        return $this->decider_type === 'user';
    }

    public function isDecidedBy(Model $user): bool
    {
        $roleIds = $user->role_ids;
        $deciderId = $this->decider_id;

        if ($this->isUserDecider()) {
            return $deciderId === $user->id;
        }

        return in_array($deciderId, $roleIds);
    }

    public function isNullAction(): bool
    {
        return is_null($this->requisition_action_id);
    }

    public function hasFlowBack(): bool
    {
        return !is_null($this->flow_back);
    }

    public function duplicate(array $attributes = [], ?array $except = null): static
    {
        $except = $except ?? $this->defaultReplicateExcept;
        return $this->replicate($except)->fill($attributes);
    }

    public function duplicateToSourceFlowBack(array $attributes = [], ?array $except = null): static
    {
        return $this->flowBack->duplicate($attributes, $except);
    }

    public function setPendingRequisition(): void
    {
        if ($this->requisition->isNotDraft()) return;

        $this->requisition->updatePendingStatus();
    }

    public function approveRequisition(): void
    {
        $this->requisition->updateApproveStatus();
    }
}
