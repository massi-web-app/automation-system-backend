<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Requisition\Database\Factories\RequisitionTypeFactory;

class RequisitionType extends Model
{
    //region model config
    use HasFactory;
    protected $table = 'requisition_types';
    protected $fillable = ['title'];
    //endregion


    //region model factory
    public static function newFactory(): RequisitionTypeFactory
    {
        return RequisitionTypeFactory::new();
    }
    //endregion model factory

    public function templates(): HasMany
    {
        return $this->hasMany(RequisitionTemplate::class, 'requisition_type_id');
    }

    public function accesses(): MorphMany
    {
        return $this->morphMany(RequisitionAccess::class, 'resource');
    }

    public function hasTemplate(): bool
    {
        return $this->templates()->exists();
    }
}
