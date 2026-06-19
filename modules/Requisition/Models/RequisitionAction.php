<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class RequisitionAction extends Model
{
    protected $table = 'requisition_actions';

    protected $fillable = [
        'title',
        'description',
        'action_type_id',
    ];
    //endregion

    //region relation 

    public function actionType(): BelongsTo
    {
        return $this->belongsTo(ActionType::class);
    }

    public function stepActions(): HasMany
    {
        return $this->hasMany(RequisitionStepAction::class, 'requisition_action_id');
    }

    //endregion relation

    public function code(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->actionType?->code
        );
    }

    public function isForRequester(): bool
    {
        return in_array($this->code, ['reject', 'return_to_requester']);
    }
}