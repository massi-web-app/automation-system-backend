<?php

namespace Modules\User\Filters;

use Illuminate\Database\Eloquent\Builder;

class ColleagueFilter extends QueryFilter
{

     public function name($value): Builder
     {
          return $this->builder->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$value}%"]);
     }

     public function email($value): Builder
     {
          return $this->builder->where('email', $value);
     }

     public function nationalCode($value): Builder
     {
          return $this->builder->where('national_code', $value);
     }

     public function phone($value): Builder
     {
          return $this->builder->where('phone', $value);
     }
}
