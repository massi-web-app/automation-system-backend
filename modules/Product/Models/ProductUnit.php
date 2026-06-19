<?php

namespace Modules\Product\Models;

use Illuminate\Bus\Batch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductUnit extends Model
{
    //region model config

    protected $table = 'product_units';
    protected $fillable = ['product_id', 'unit_id', 'is_base_unit', 'conversion_to_base'];

    protected $casts = [
        'is_base_unit' => 'boolean',
    ];
    //endregion

    //region model relations

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }


    public function batches(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    //endregion
}
