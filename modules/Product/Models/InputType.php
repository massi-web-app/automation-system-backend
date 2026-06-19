<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;


class InputType extends Model
{
    protected $table = "input_types";

    protected $fillable = ['title', 'description'];

    public function scopeImage(Builder $query): void
    {
        $query->where('title', 'image');
    }

    public function isImage(): bool
    {
        return $this->title == "image";
    }
}
