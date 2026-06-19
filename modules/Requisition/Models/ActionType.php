<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Model;

class ActionType extends Model
{
    
    protected $table = 'action_types';

    protected $fillable = [
        'title',
        'code'
    ];
    //endregion


    //region model factory
    //endregion model factory

}
