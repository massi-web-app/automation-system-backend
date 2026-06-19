<?php

namespace Modules\SimCharge\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\SimCharge\Enums\OperatorEnum;

class Operator extends Model
{

    protected $fillable = [
        'name',
        'display_name',
    ];

    protected function casts(): array
    {
        return [
            'name' => OperatorEnum::class,
        ];
    }
}
