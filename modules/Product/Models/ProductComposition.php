<?php

namespace Modules\Product\Models;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class ProductComposition extends Model
{
    //region model config
    protected $table = 'product_compositions';

    protected $fillable = [
        'parent_product_id',
        'parent_index_id',
        'parent_product_batch_id',
        'child_product_id',
        'child_index_id',
        'child_product_batch_id',
        'date_in',
        'date_out'
    ];

    //endregion


    //region relations
    public function parentProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'parent_product_id');
    }

    public function childProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'child_product_id');
    }

    public function scopeActive($query)
    {
        return $query->whereNull('date_out');
    }

    public function childrenHierarchy(?string $filter = null): HasMany
    {
        return $this->hasMany(
            static::class,
            'parent_index_id',
            'child_index_id'
        )
            ->with(['childrenHierarchy' => fn($q) => $q->statusFilter($filter)])
            ->withChildProductAttribute()
            ->statusFilter($filter);
    }

    public function childAttributeValues(): HasMany
    {
        return $this->hasMany(
            ProductAttributeValue::class,
            'serial_item_index',
            'child_index_id'
        );
    }

    public function parentAttributeValues(): HasMany
    {
        return $this->hasMany(
            ProductAttributeValue::class,
            'serial_item_index',
            'parent_index_id'
        );
    }
    //endregion


    // region attribute
    // endregion


    // region scope

    public function scopeWithChildProductAttribute(Builder $query)
    {
        $query->with([
            'childAttributeValues:id,product_attribute_id,serial_item_index,value',
            'childAttributeValues.attribute:id,name,is_selectable',
            'childAttributeValues.selectedOption:id,name',
            'childAttributeValues.attributeType',
            'childProduct',
        ]);
    }

    public function scopeStatusFilter(Builder $query, ?string $filter)
    {
        match ($filter) {
            'present' => $query->assemble(),
            'history' => $query->dissemble(),
            default => $query
        };
    }

    public function scopeAssemble($query): void
    {
        $query->whereNull('date_out');
    }

    public function scopeDissemble($query): void
    {
        $query->whereNotNull('date_out');
    }

    // endregion

    // region other method

    public function isAssembled(): bool
    {
        return is_null($this->date_out);
    }

    public function isDisassembled(): bool
    {
        return !$this->isAssembled();
    }

    // endregion
}
