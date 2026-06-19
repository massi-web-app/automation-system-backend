<?php

namespace Modules\Requisition\Database\Factories;


use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Requisition\Models\RequisitionType;

class RequisitionTypeFactory extends Factory
{
    protected $model = RequisitionType::class;

    public function definition()
    {
        return [
            'title'=>$this->faker->unique()->randomElement([
                'درخواست خرید',
                'درخواست فیش حقوقی',
                'درخواست ثبت امضای الکترونیکی',
                'درخواست تعویض کالا',
            ]),
        ];
    }
}
