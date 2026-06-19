<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Product\Traits\HasQuantityCalculationTrait;
use Modules\User\Models\User;

class ProductBatch extends Model
{
    use SoftDeletes;
    //region model traits

    use HasQuantityCalculationTrait;

    //endregion
    //region model config
    protected $table = 'product_batches';

    protected $fillable = [
        'product_id',
        'product_unit_id',
        'batch_quantity',
        'batch_status_quantity',
        'entry_date',
        'user_id',
        'updated_by',
        'damaged_quantity'
    ];

    protected $casts = [
        'batch_quantity' => 'integer',
        'batch_status_quantity' => 'integer',
        'entry_date' => 'integer',
    ];
    //endregion


    //region model relations

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }


    public function units(): HasMany
    {
        return $this->hasMany(ProductUnit::class, 'product_batch_id');
    }


    public function attributeValues(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class, 'product_batch_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function receiptItems()
    {
        return $this->hasMany(ReceiptItem::class, 'product_batch_id', 'id');
    }

    public function activeReceiptItems()
    {
        return $this->receiptItems()
            ->active();
    }

    public function productReceiptItems()
    {
        return $this->hasMany(ReceiptItem::class, 'product_id', 'product_id');
    }

    public function parentCompositions()
    {
        return $this->hasMany(ProductComposition::class, 'parent_product_batch_id');
    }

    public function compositions()
    {
        return $this->hasMany(ProductComposition::class, 'child_product_batch_id')
            ->orWhere(function ($query) {
                $query->where('parent_product_batch_id', $this->id);
            });
    }

    public function category(): HasOneThrough
    {
        return $this->hasOneThrough(
            ProductCategory::class,
            Product::class,
            'id',
            'id',
            'product_id',
            'product_category_id'
        );
    }
    //endregion

    //region custom method

    public function getSerialAttributes(): Collection
    {
        return $this->category->serialAttributes;
    }

    public function getGeneralAttributes(): Collection
    {
        return $this->category->generalAttributes;
    }

    public function hasDraftReceipt(): bool
    {
        return $this->receiptItems()->draftReceipt()->exists();
    }

    public function hasActiveReceipt(): bool
    {
        return $this->activeReceiptItems()->exists();
    }

    public function increaseDamagedQuantity(float $quantity): void
    {
        $this->damaged_quantity = $this->damaged_quantity + $quantity;
        $this->batch_status_quantity = $this->batch_status_quantity - $quantity;
    }

    public function decreaseDamagedQuantity(float $quantity): void
    {
        $this->damaged_quantity = $this->damaged_quantity - $quantity;
        $this->batch_status_quantity = $this->batch_status_quantity + $quantity;
    }

    //endregion
}
