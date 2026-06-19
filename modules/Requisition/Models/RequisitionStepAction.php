<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequisitionStepAction extends Model
{

    protected $table = 'requisition_step_actions';

    protected $fillable = [
        'requisition_action_id',
        'is_active',
        'requisition_step_id',
        'requisition_template_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    //region relation 

    public function requisitionAction(): BelongsTo
    {
        return $this->belongsTo(RequisitionAction::class);
    }

    public function requisitionStep(): BelongsTo
    {
        return $this->belongsTo(RequisitionStep::class);
    }

    public function requisitionTemplate(): BelongsTo
    {
        return $this->belongsTo(RequisitionTemplate::class);
    }

    //endregion relation

    //region model factory
    //endregion model factory
}
