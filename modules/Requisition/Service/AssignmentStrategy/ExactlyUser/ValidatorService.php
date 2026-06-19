<?php

namespace Modules\Requisition\Service\AssignmentStrategy\ExactlyUser;

use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyValidator;
use Modules\Requisition\Http\Rules\UniqueStrategyForApprover;

class ValidatorService implements StrategyValidator
{
     private int $approverId;
     private const APPROVER_TYPE = 'user';


     public function validate(array $data): array
     {
          $this->approverId = Arr::get($data, 'approver_id');

          validator($data, $this->rules())->validate();

          return data_fill($data, 'approver_type', self::APPROVER_TYPE);
     }

     private function rules(): array
     {
          return [

               'approver_id' => [
                    'required',
                    Rule::exists('users', 'id'),
               ],

               'assignment_strategy_id' => [
                    new UniqueStrategyForApprover($this->approverId, self::APPROVER_TYPE),
               ]
          ];
     }
}
