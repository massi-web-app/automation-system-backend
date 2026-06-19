<?php

namespace Modules\SimCharge\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class SimChargeReport extends Model
{

    protected $table = 'sim_charge_reports';

    protected $fillable = [
        'sim_charge_id',
        'assignment_id',
        'reported_by',
        'description',
    ];


    public function reportedBy(): BelongsTo
    {
        return $this->belongsTo(config('user_module.user_model'), 'reported_by')
            ->with('colleague');
    }

    public function simCharge(): BelongsTo
    {
        return $this->belongsTo(SimCharge::class, 'sim_charge_id');
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(SimChargeAssignment::class, 'assignment_id');
    }

    public function chargeRequisition(): HasOneThrough
    {
        return $this->hasOneThrough(
            SimChargeRequisition::class,
            SimChargeAssignment::class,
            'id',
            'id',
            'assignment_id',
            'charge_request_id'
        );
    }

    public function createdAtTimestampMs(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->created_at->getTimestampMs()
        );
    }
}
