<?php

namespace Modules\Product\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Product\Models\ProductCategory;

class ProductCategoryFactory extends Factory
{
    protected $model = ProductCategory::class;


    public function definition(): array
    {
        return [
            'title' => $this->faker->word(),
            'image' => null,
            'parent_id' => null
        ];
    }


}
