<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\Requisition\Builders\RequisitionAccessBuilder;

/**
 * @method static \Modules\Requisition\Builders\RequisitionAccessBuilder; query()
 * @mixin RequisitionAccessBuilder
 */
class RequisitionAccess extends Model
{

    //region Config
    protected $fillable = [
        'setting_id',
        'target_type',
        'target_id',
        'resource_id',
        'resource_type',
        'is_active',
    ];

    public function newEloquentBuilder($query): RequisitionAccessBuilder
    {
        return new RequisitionAccessBuilder($query);
    }
    //endregion


    //region Casts
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
    //endregion

    //region Relationships
    public function resource(): MorphTo
    {
        return $this->morphTo(
            'resource',
            'resource_type',
            'resource_id'
        );
    }

    public function target()
    {
        return $this->morphTo(
            'target',
            'target_type',
            'target_id'
        );
    }
    //endregion

    //region Accessors
    protected function targetType(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value == "all" ? null : $value,
        );
    }

    protected function targetName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->target?->display_name,
        );
    }
    //endregion

    //region Relationships
    public function setting(): BelongsTo
    {
        return $this->belongsTo(RequisitionSetting::class, 'setting_id');
    }

    //endregion


    //region Scopes
    //endregion

    //region Custom Methods

    public function isAllTarget(): bool
    {
        return $this->getRawOriginal('target_type') === "all";
    }
    //endregion

}
