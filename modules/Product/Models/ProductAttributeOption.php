<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductAttributeOption extends Model
{
    //region model config
    protected $table = 'product_attribute_options';
    protected $fillable = ['name'];

    protected $hidden = ['pivot'];


    //endregion


    //region model relations

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(ProductAttribute::class,'product_attribute_id');
    }

    public function attributeValues(): HasMany|ProductAttributeOption
    {
        return $this->hasMany(ProductAttributeValue::class,'value');
    }



    //todo: remove this method after fix it show product
    public function productAttributes(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductAttribute::class,
            'product_attribute_selected',
            'product_attribute_option_id',
            'product_attribute_id'
        );
    }
    //endregion
}
