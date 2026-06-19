<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Product\Filters\Filterable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Product\Filters\ProductCategoryFilter;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Product\Database\Factories\ProductCategoryFactory;

class ProductCategory extends Model
{
    use Filterable;

    //region model config
    protected string $filterClass = ProductCategoryFilter::class;

    protected $table = 'product_categories';
    protected $fillable = ['title', 'image', 'parent_id'];

    //endregion


    //region model relations


    public function products(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function product(): HasOne
    {
        return $this->hasOne(Product::class);
    }

    public function children()
    {
        return $this->hasMany(ProductCategory::class, 'parent_id', 'id')->with('children');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'parent_id');
    }

    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(ProductAttribute::class, ProductCategoryAttribute::class)
            ->withPivot([
                'is_required',
                'position'
            ]);
    }

    public function generalAttributes(): BelongsToMany
    {
        return $this->belongsToMany(ProductAttribute::class, ProductCategoryAttribute::class)
            ->withPivot([
                'is_required',
                'position'
            ])
            ->where('is_general', true);
    }

    public function serialAttributes(): BelongsToMany
    {
        return $this->belongsToMany(ProductAttribute::class, ProductCategoryAttribute::class)
            ->withPivot([
                'is_required',
                'position'
            ])
            ->where('is_general', false);
    }

    public static function factory(): ProductCategoryFactory
    {
        return new ProductCategoryFactory();
    }

    //endregion

    public function getAllChildrenIds(): array
    {
        $ids = [];

        foreach ($this->children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $child->getAllChildrenIds());
        }

        return $ids;
    }

    public function descendantIds(): array
    {
        return $this->children
            ->flatMap(fn($child) => [
                $child->id,
                ...$child->descendantIds()
            ])
            ->toArray();
    }

    public function descendantAndSelfIds(): array
    {
        return collect([$this->id])
            ->merge($this->descendantIds())
            ->toArray();
    }
}
