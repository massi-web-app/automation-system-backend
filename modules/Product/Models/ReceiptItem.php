<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReceiptItem extends Model
{
    use SoftDeletes;

    //region model config

    protected $table = 'receipt_items';


    protected $fillable = [
        'receipt_id',
        'product_id',
        'product_batch_id',
        'serial_item_index',
        'exit_receipt_id',
        'quantity',
        'returned_at',
        'notes',
        'active_quantity',
    ];

    protected $with = ['receipt'];

    //endregion

    /**
     * Relationships
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function exitReceipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class, 'exit_receipt_id');
    }

    public function batchAttributeValues(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class, 'product_batch_id', 'product_batch_id');
    }


    // region scope

    public function scopeDraftReceipt(Builder $query): void
    {
        $query->whereHas('receipt', fn($query) => $query->draft());
    }

    public function scopeWithProduct(Builder $query): void
    {
        $query->with('product');
    }

    public function scopeWithBatchAttributeValues(Builder $query): void
    {
        $query->with([
            'batchAttributeValues' => function ($query) {
                $query
                    ->with(['attribute', 'selectedOption'])
                    ->existsRelatedSerialInReceiptItem();
            }
        ]);
    }

    public function scopeWithVisibleAttributeValues(Builder $query): void
    {
        $query->with([
            'batchAttributeValues' => function ($query) {
                $query
                    ->with(['attribute', 'selectedOption'])
                    ->withTrashed()
                    ->visibleAndRelatedItem();
            }
        ]);
    }

    public function scopeGenerate(Builder $query): void
    {
        $query->whereHas('receipt', fn($query) => $query->generateReceipt());
    }

    public function scopeGenerateSigned(Builder $query): void
    {
        $query->whereHas('receipt', fn($query) => $query->generateReceipt()->signed());
    }

    public function scopeActive(Builder $query): void
    {
        $query->generateSigned()
            ->whereNull('returned_at')
            ->whereNot('quantity', 0);
    }

    // endregion

    // Methods
    public function isSerialProduct(): bool
    {
        return !is_null($this->serial_item_index);
    }

    public function attributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class, function ($query) {
            $query->whereColumn('product_attribute_values.product_id', 'receipt_items.product_id')
                ->whereColumn('product_attribute_values.product_batch_id', 'receipt_items.product_batch_id')
                ->whereColumn('product_attribute_values.serial_item_index', 'receipt_items.serial_item_index');
        });
    }
}
