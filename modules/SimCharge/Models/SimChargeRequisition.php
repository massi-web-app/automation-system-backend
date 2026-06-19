<?php

namespace Modules\SimCharge\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Modules\SimCharge\Enums\TargetKindEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

class SimChargeRequisition extends Model
{

    protected $table = 'sim_charge_requisitions';

    protected $fillable = [
        'requested_by',
        'requested_amount',
        'assigned_amount',
        'operator_id',
        'target_kind',
        'target_type',
        'target_id',
        'user_note',
    ];


    protected function casts(): array
    {
        return [
            'target_kind' => TargetKindEnum::class,
        ];
    }

    public function simCharges(): BelongsToMany
    {
        return $this->belongsToMany(
            SimCharge::class,
            'sim_charge_assignments',
            'charge_request_id',
            'sim_charge_id'
        )
            ->withPivot(['assigned_to', 'assigned_by']);
    }

    public function target(): MorphTo
    {
        return $this->morphTo(
            __FUNCTION__,
            'target_type',
            'target_id'
        )->morphWith([
            config('user_module.user_model') => ['colleague'],
        ]);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class, 'operator_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(config('user_module.user_model'), 'requested_by')
            ->with('colleague');
    }

    public function createdAtTimestampMs(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->created_at->getTimestampMs()
        );
    }

    public function getUsedBy()
    {
        return match ($this->target_kind) {
            TargetKindEnum::SELF => $this->requestedBy,
            default => $this->target
        };
    }

    public function getUsedType()
    {
        return match ($this->target_kind) {
            TargetKindEnum::SELF, TargetKindEnum::OTHER => 'user',
            default => $this->target_type
        };
    }

    public function isRelatedToUser(Model $user): bool
    {
        if ($this->isRequestedByUser($user)) return true;

        return $this->isAssignedToUser($user);
    }

    public function isRequestedByUser(Model $user): bool
    {
        return $this->requested_by === $user->id;
    }

    public function isAssignedToUser(Model $user): bool
    {
        if ($this->target_type !== 'user') return false;

        return $this->target_id == $user->id;
    }

    public function isAssigned(): bool
    {
        if ($this->target_type !== 'user') return false;

        return $this->target_id == Auth::id();
    }

    public function scopeUserTarget(Builder $query, int $userId): void
    {
        $query->where('target_type', 'user')
            ->where('target_id', $userId);
    }
}
