<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;

class FormSession extends Model
{
    //region model config
    protected $table = 'form_sessions';

    protected $fillable = ['session_id', 'form_type', 'current_step', 'data', 'expires_at'];

    protected $casts = [
        'data' => 'array',
        'expires_at' => 'datetime'
    ];
    //endregion
}
