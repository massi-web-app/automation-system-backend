<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\User\Models\User;

class ReceiptStatusHistory extends Model
{
    protected $table = 'receipt_status_history';

    protected $fillable = [
        'receipt_id',
        'from_status',
        'to_status',
        'changed_by_user_id',
        'reason'
    ];

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }

}
