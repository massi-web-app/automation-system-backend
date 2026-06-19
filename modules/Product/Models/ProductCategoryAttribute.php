<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCategoryAttribute extends Model
{
    //region model config
    protected $table = 'product_category_attribute';
    protected $fillable = [
        'product_category_id',
        'product_attribute_id',
        'is_required',
        'position',
        'is_visible',
    ];

    public $timestamps = false;

    protected $casts = [
        'is_required' => 'boolean',
    ];

    //endregion

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(ProductAttribute::class, 'product_attribute_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }
}
