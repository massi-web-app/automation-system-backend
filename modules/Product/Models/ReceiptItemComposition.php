<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceiptItemComposition extends Model
{
    protected $fillable = [
        'receipt_item_id',
        'parent_product_id',
        'parent_index_id',
        'child_product_id',
        'child_index_id',
        'relation_type'
    ];

    //region model config


    //region relations
    public function receiptItem(): BelongsTo
    {
        return $this->belongsTo(ReceiptItem::class);
    }

    public function parentProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'parent_product_id');
    }

    public function childProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'child_product_id');
    }

}
