<?php

namespace Modules\SimCharge\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\SimCharge\Enums\AmountEnum;
use Modules\SimCharge\Enums\UsageStatusEnum;
use Modules\SimCharge\Enums\HealthStatusEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class SimCharge extends Model
{

    protected $table = 'sim_charges';

    protected $fillable = [
        'code',
        'amount',
        'operator_id',
        'usage_status',
        'health_status',
        'created_by',
        'user_serial',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'usage_status' => UsageStatusEnum::class,
            'health_status' => HealthStatusEnum::class,
            'amount' => AmountEnum::class,
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(config('user_module.user_model'), 'created_by');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class, 'operator_id');
    }

    public function assignment(): HasOne
    {
        return $this->hasOne(SimChargeAssignment::class, 'sim_charge_id');
    }

    public function reports(): HasMany
    {
        return $this
            ->hasMany(SimChargeReport::class, 'sim_charge_id')
            ->latest();
    }

    public function chargeRequisition(): HasOneThrough
    {
        return $this->hasOneThrough(
            SimChargeRequisition::class,
            SimChargeAssignment::class,
            'sim_charge_id',
            'id',
            'id',
            'charge_request_id',
        );
    }

    public function isUsed(): bool
    {
        return $this->usage_status == UsageStatusEnum::USED;
    }

    public function isAvailable(): bool
    {
        return $this->usage_status == UsageStatusEnum::AVAILABLE;
    }

    public function amountValue(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->amount->value
        );
    }
}
