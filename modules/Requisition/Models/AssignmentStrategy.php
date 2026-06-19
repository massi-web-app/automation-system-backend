<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssignmentStrategy extends Model
{
    //region model config
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'description',
    ];
    //endregion


    //region model factory
    //endregion model factory


}
