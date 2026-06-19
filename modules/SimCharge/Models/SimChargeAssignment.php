<?php

namespace Modules\SimCharge\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimChargeAssignment extends Pivot
{

    protected $table = 'sim_charge_assignments';

    protected $fillable = [
        'sim_charge_id',
        'charge_request_id',
        'assigned_by',
        'assigned_to',
    ];

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(SimChargeRequisition::class, 'charge_request_id');
    }
}
