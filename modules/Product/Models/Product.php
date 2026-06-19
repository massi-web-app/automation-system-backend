<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Product\Traits\HasQuantityCalculationTrait;

class Product extends Model
{
    //region model config

    use HasQuantityCalculationTrait, SoftDeletes;

    protected $table = 'products';
    protected $fillable = [
        'title',
        'min_stock_alert',
        'product_category_id',
        'total_quantity'
    ];
    //endregion


    //region relations

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function batches(): Product|HasMany
    {
        return $this->hasMany(ProductBatch::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function productAttributes(): HasManyThrough
    {
        return $this->hasManyThrough(
            ProductAttribute::class,
            ProductCategoryAttribute::class,
            'product_category_id',
            'id',
            'product_category_id',
            'product_attribute_id'
        );
    }

    public function receiptItems(): HasMany
    {
        return $this->hasMany(ReceiptItem::class, 'product_id');
    }
    //endregion

    //region method the model


    //calculate quantity
    public function getTotalQuantity()
    {
        return $this->batches()->sum('quantity');
    }

    public function baseProductUnit(): HasMany
    {
        return $this->hasMany(ProductUnit::class)->where('is_base_unit', true);
    }

    public function baseUnit(): HasOneThrough
    {
        return $this->hasOneThrough(
            Unit::class,
            ProductUnit::class,
            'product_id',
            'id',
            'id',
            'unit_id'
        )->where('is_base_unit', true);
    }
    //endregion


}
