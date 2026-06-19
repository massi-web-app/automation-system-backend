<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Requisition\Builders\RequisitionSettingBuilder;
use Modules\Requisition\Enums\ScheduleTypeEnum;

/**
 * @method static \Modules\Requisition\Builders\RequisitionSettingBuilder; query()
 * @mixin \Modules\Requisition\Builders\RequisitionSettingBuilder
 */

class RequisitionSetting extends Model
{

    //region Config
    public $timestamps = false;

    protected $fillable = [
        'schedule_type',
        'payload'
    ];


    public function newEloquentBuilder($query): RequisitionSettingBuilder
    {
        return new RequisitionSettingBuilder($query);
    }
    //endregion

    //region Casts

    protected function casts(): array
    {
        return [
            'schedule_type' => ScheduleTypeEnum::class,
            'payload' => 'array'

        ];
    }

    //endregion

    //region Relationships
    public function accesses(): HasMany
    {
        return $this->hasMany(RequisitionAccess::class, 'setting_id');
    }
    //endregion

    //region Accessors
    //endregion

    //region Scopes
    //endregion

    //region Custom Methods
    public function isAlways(): bool
    {
        return $this->schedule_type == ScheduleTypeEnum::ALWAYS;
    }
    //endregion

}
