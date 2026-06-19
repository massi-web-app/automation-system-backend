<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Attributes\CollectedBy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Modules\Requisition\Collections\RequisitionCollection;
use Modules\Requisition\Enums\RequisitionStatusEnum;
use Modules\Requisition\Filters\Filterable;
use Modules\Requisition\Filters\RequisitionFilter;
use Modules\Requisition\Models\RequisitionTemplate;
use Modules\Requisition\Observers\RequisitionObserver;

#[ObservedBy([RequisitionObserver::class])]
#[CollectedBy(RequisitionCollection::class)]
class Requisition extends Model
{
    //region model config
    use HasFactory, SoftDeletes, Filterable;

    protected $fillable = [
        'subject',
        'description',
        'request_number',
        'status',
        'user_id',
        'department_id',
        'requisition_template_id',
        'parent_request_id',
    ];
    //endregion

    protected $casts = [
        'status' => RequisitionStatusEnum::class,
    ];

    protected string $filterClass = RequisitionFilter::class;

    //region relation 

    public function template(): BelongsTo
    {
        return $this->belongsTo(RequisitionTemplate::class, 'requisition_template_id');
    }

    public function templateWithTrashed(): BelongsTo
    {
        return $this->belongsTo(
            RequisitionTemplate::class,
            'requisition_template_id'
        )->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('user_module.user_model'), 'user_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(config('department_module.department_model'), 'department_id');
    }

    public function userDepartmentRole()
    {
        return $this->hasOne(config('role_permission_module.user_department_role_model'), 'user_id', 'user_id')
            ->whereColumn('department_id', '=', 'user_department_roles.department_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_request_id');
    }

    public function flowsSorted(): HasMany
    {
        return $this->hasMany(RequisitionFlow::class, 'requisition_id')
            ->orderByRaw('requisition_action_id IS NULL')
            ->orderBy('requisition_action_id');
    }

    public function flows(): HasMany
    {
        return $this->hasMany(RequisitionFlow::class, 'requisition_id');
    }

    public function requesterFiles(): HasMany
    {
        return $this->hasMany(RequisitionFile::class, 'requisition_id')
            ->whereNull('requisition_flow_id');
    }

    public function activeFlow(): HasOne
    {
        return $this->hasOne(RequisitionFlow::class, 'requisition_id')
            ->whereNull('requisition_action_id');
    }

    public function latestFlow(): HasOne
    {
        return $this
            ->hasOne(RequisitionFlow::class, 'requisition_id')
            ->latestOfMany();
    }

    public function lastActionForAuthUser(): HasOneThrough
    {
        return $this->hasOneThrough(
            RequisitionAction::class,
            RequisitionFlow::class,
            'requisition_id',
            'id',
            'id',
            'requisition_action_id',
        )
            ->whereNotNull('requisition_flows.requisition_action_id')
            ->where('decider_type', 'user')
            ->where('decider_id', Auth::id())
            ->latest();
    }

    public function activeTemplateStep(): HasOneThrough
    {
        return $this->hasOneThrough(
            RequisitionTemplateStep::class,
            RequisitionFlow::class,
            'requisition_id',
            'id',
            'id',
            'template_step_id'
        )
            ->whereNull('requisition_action_id');
    }

    public function latestTemplateStep(): HasOneThrough
    {
        return $this->hasOneThrough(
            RequisitionTemplateStep::class,
            RequisitionFlow::class,
            'requisition_id',
            'id',
            'id',
            'template_step_id'
        )
            ->latestOfMany();
    }


    public function files()
    {
        return $this->hasMany(RequisitionFile::class, 'requisition_id');
    }

    public function templateSteps(): HasMany
    {
        return $this->hasMany(
            RequisitionTemplateStep::class,
            'requisition_template_id',
            'requisition_template_id'
        );
    }

    //endregion relation

    //region attribute

    public function currentFlow(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->activeFlow
        );
    }


    public function createdAtHuman(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->created_at->diffForHumans()
        );
    }

    public function timestampCreatedAt(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->created_at->timestamp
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

    public function canEditRequisition(): bool
    {
        return in_array(
            $this->status,
            [RequisitionStatusEnum::Draft, RequisitionStatusEnum::Returned],
            true
        );
    }

    public function cannotEditRequisition(): bool
    {
        return !$this->canEditRequisition();
    }

    public function isDraft(): bool
    {
        return $this->status === RequisitionStatusEnum::Draft;
    }

    public function isReturned(): bool
    {
        return $this->status === RequisitionStatusEnum::Returned;
    }

    public function isNotDraft(): bool
    {
        return !$this->isDraft();
    }

    public function isOpen(): bool
    {
        return ($this->status == RequisitionStatusEnum::Draft)
            ||
            ($this->status == RequisitionStatusEnum::Pending);
    }

    public function isClose(): bool
    {
        return ($this->status == RequisitionStatusEnum::Approved)
            ||
            ($this->status == RequisitionStatusEnum::Rejected);
    }

    public function updatePendingStatus(): void
    {
        $this->update(['status' => RequisitionStatusEnum::Pending]);
    }

    public function updateApproveStatus(): void
    {
        $this->update(['status' => RequisitionStatusEnum::Approved]);
    }

    public function updateRejectStatus(): void
    {
        $this->update(['status' => RequisitionStatusEnum::Rejected]);
    }

    public function updateTerminateStatus(): void
    {
        $this->update(['status' => RequisitionStatusEnum::Terminate]);
    }

    public function updateReturnStatus(): void
    {
        $this->update(['status' => RequisitionStatusEnum::Returned]);
    }

    //endregion

    //region model factory
    //endregion model factory

    public function scopeWhereOpen(Builder $query): void
    {
        $query->whereNotIn(
            'status',
            [
                RequisitionStatusEnum::Approved,
                RequisitionStatusEnum::Rejected,
                RequisitionStatusEnum::Terminate,
            ]
        );
    }

    public function scopeWhereClose(Builder $query): void
    {
        $query->whereIn(
            'status',
            [
                RequisitionStatusEnum::Approved,
                RequisitionStatusEnum::Rejected,
                RequisitionStatusEnum::Terminate,
            ]
        );
    }
}
