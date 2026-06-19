<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductAttributeValueLog extends Model
{

    //region  model config
    protected $table = 'product_attribute_value_logs';

    protected $fillable = [
        'receipt_id',
        'attribute_value_id',
        'old_value',
        'new_value',
        'changed_by',
    ];


    public function attributeValue(): BelongsTo
    {
        return $this->belongsTo(
            ProductAttributeValue::class,
            'attribute_value_id',
        );
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(
            config('user_module.user_model'),
            'changed_by',
        );
    }

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class);
    }


    public function createdAtTimestampMs(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->created_at->getTimestampMs()
        );
    }

    public function updatedAtTimestampMs(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->updated_at->getTimestampMs()
        );
    }
}
