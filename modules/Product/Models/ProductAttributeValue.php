<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Modules\Product\Observers\ProductAttributeValueObserver;

#[ObservedBy([ProductAttributeValueObserver::class])]
class ProductAttributeValue extends Model
{
    use SoftDeletes;

    //region  model config
    protected $table = 'product_attribute_values';

    protected $fillable = ['product_id', 'product_attribute_id', 'value', 'product_batch_id', 'serial_item_index'];

    protected $casts = [
        'serial_item_index' => 'integer',
    ];

    //endregion

    //region model config

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(ProductAttribute::class, 'product_attribute_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function selectedOption(): BelongsTo
    {
        return $this->belongsTo(ProductAttributeOption::class, 'value');
    }

    public function valueLogs(): HasMany
    {
        return $this->hasMany(ProductAttributeValueLog::class, 'attribute_value_id');
    }

    public function categoryAttributes()
    {
        return $this->hasManyThrough(
            ProductCategoryAttribute::class,
            Product::class,
            'id',
            'product_category_id',
            'product_id',
            'product_category_id'
        );
    }

    public function visibleCategoryAttribute()
    {
        return $this->hasOneThrough(
            ProductCategoryAttribute::class,
            Product::class,
            'id',
            'product_category_id',
            'product_id',
            'product_category_id'
        )->whereColumn(
            'product_category_attribute.product_attribute_id',
            'product_attribute_values.product_attribute_id'
        )->where('is_visible', true);
    }


    public function receiptItems(): ProductAttributeValue|HasMany
    {
        return $this->hasMany(ReceiptItem::class, 'product_id', 'product_id')
            ->whereColumn(
                'receipt_items.product_id',
                'product_attribute_values.product_id'
            )
            ->whereColumn(
                'receipt_items.product_batch_id',
                'product_attribute_values.product_batch_id'
            )
            ->whereColumn(
                'receipt_items.serial_item_index',
                'product_attribute_values.serial_item_index'
            );
    }

    public function activeReceiptItem()
    {
        return $this->hasOne(ReceiptItem::class, 'serial_item_index', 'serial_item_index')
            ->where('product_id', $this->product_id)
            ->where('product_batch_id', $this->product_batch_id)
            ->whereNull('returned_at')
            ->latest();
    }

    public function childComposition(): HasMany
    {
        return $this->hasMany(
            ProductComposition::class,
            'parent_index_id',
            'serial_item_index'
        )
            ->whereNull('date_out');
    }

    public function parentComposition(): HasOne
    {
        return $this->hasOne(
            ProductComposition::class,
            'child_index_id',
            'serial_item_index'
        )
            ->whereNull('date_out');
    }

    public function attributeType(): HasOneThrough
    {
        return $this->hasOneThrough(
            InputType::class,
            ProductAttribute::class,
            'id',
            'id',
            'product_attribute_id',
            'input_type_id'
        );
    }


    public function ReceiptItemsWithoutSerial(): HasMany
    {
        return $this->hasMany(ReceiptItem::class, 'product_id', 'product_id')
            ->whereColumn(
                'receipt_items.product_id',
                'product_attribute_values.product_id'
            )
            ->whereColumn(
                'receipt_items.product_batch_id',
                'product_attribute_values.product_batch_id'
            );
    }

    //endregion

    //region model accessor

    public function getDisplayValueAttribute()
    {
        if ($this->attribute && $this->attribute->is_selectable) {
            return $this->selectedOption ? $this->selectedOption->name : $this->value;
        }

        return $this->value;
    }

    public function isSerial(): bool
    {
        return !is_null($this->serial_item_index);
    }

    public function isTypeImage(): bool
    {
        return $this->attributeType->isImage();
    }

    //endregion


    public function scopeAttributeAndValue(Builder $query, int $attributeId, mixed $value): void
    {
        $query->where('product_attribute_id', $attributeId)
            ->where('value', $value);
    }

    public function scopeBatchAndSerialItem(Builder $query, int $batchId, ?int $serialItem): void
    {
        $query->where('product_batch_id', $batchId)
            ->groupeSerial($serialItem);
    }

    public function scopeGroupeSerial(Builder $query, ?int $serialItem): void
    {
        $query->where('serial_item_index', $serialItem)
            ->orWhereNull('serial_item_index');
    }

    public function scopeExistsRelatedSerialInReceiptItem(Builder $query): void
    {
        $query->whereExists(function (QueryBuilder $sub) {
            $sub->select(DB::raw(1))
                ->from('receipt_items')
                ->whereColumn(
                    'receipt_items.serial_item_index',
                    'product_attribute_values.serial_item_index'
                )
                ->orWhereNull('product_attribute_values.serial_item_index');
        });
    }

    public function scopeVisibleAndRelatedItem(Builder $query): void
    {
        $query
            ->hasVisible()
            ->existsRelatedSerialInReceiptItem()
            ->with('attributeType');
    }

    public function scopeExistsInReceiptItems(Builder $query): Builder
    {
        return $query->whereExists(function (Builder $subQuery) {

            $subQuery->selectRaw(1)
                ->from('receipt_items')
                ->whereColumn(
                    'receipt_items.product_id',
                    'product_attribute_values.product_id'
                )
                ->whereColumn(
                    'receipt_items.product_batch_id',
                    'product_attribute_values.product_batch_id'
                )
                ->whereColumn(
                    'receipt_items.serial_item_index',
                    'product_attribute_values.serial_item_index'
                );
        });
    }

    public function scopeHasImageAttrType(Builder $query): void
    {
        $query->whereHas(
            'attributeType',
            function ($inputTypeQuery) {
                $inputTypeQuery->image();
            }
        );
    }

    public function scopeHasVisible(Builder $query): void
    {
        $query->has('visibleCategoryAttribute');
    }
}
