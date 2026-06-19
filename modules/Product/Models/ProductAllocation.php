<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ProductAllocation extends Model
{

    protected $fillable = [
        'product_id',
        'product_batch_id',
        'serial_item_index',
        'owner_type',
        'owner_id',
        'receipt_id',
        'status',
        'allocated_at',
        'returned_at'
    ];

    protected $casts = [
        'allocated_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function owner(): MorphTo
    {
        return $this->morphTo('owner');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'allocated';
    }

}
