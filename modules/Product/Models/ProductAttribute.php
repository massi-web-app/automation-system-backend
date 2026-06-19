<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductAttribute extends Model
{

    //region mode config

    protected $table = 'product_attributes';

    protected $fillable = ['name', 'input_type_id', 'is_selectable', 'description', "is_unique", "is_general"];


    protected $casts = [
        'is_selectable' => 'boolean',
        'is_unique' => 'boolean',
        'is_general' => 'boolean',
    ];

    protected $with = ['inputType'];
    //endregion model config


    //region model relations

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(ProductCategory::class, ProductCategoryAttribute::class)
            ->withPivot([
                'position',
                'is_required'
            ]);
    }

    public function inputType(): BelongsTo
    {
        return $this->belongsTo(InputType::class, 'input_type_id', 'id');
    }


    public function selectedOptions(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductAttributeOption::class,
            'product_attribute_selected',
            'product_attribute_id',
            'product_attribute_option_id'
        )->select('product_attribute_options.id', 'product_attribute_options.name');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function attribute()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function values(): ProductAttribute|HasMany
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    public function options(): ProductAttribute|HasMany
    {
        return $this->hasMany(ProductAttributeOption::class);
    }

    public function categoryAttributes()
    {
        return $this->hasMany(ProductCategoryAttribute::class, 'product_attribute_id');
    }

    //endregion

    //region custom method

    public function isImageInputType(): bool
    {
        return $this->inputType->isImage();
    }

    public function isRequiredFor($categoryId): bool
    {
        return $this->cacheMutatedAttributes->contains(
            fn($categoryAttribute) =>
            $categoryAttribute->product_category_id == $categoryId && $categoryAttribute->is_required
        );
    }

    public function isUnique(): bool
    {
        return $this->is_unique;
    }

    public function isSelectable(): bool
    {
        return $this->is_selectable;
    }

    public function isGeneral(): bool
    {
        return $this->is_general;
    }

    public function hasSelectOption(int $value): bool
    {
        return $this->selectedOptions->find((int) $value) ? true : false;
    }
    //endregion
}
