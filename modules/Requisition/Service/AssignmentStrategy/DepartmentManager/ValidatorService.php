<?php

namespace Modules\Requisition\Service\AssignmentStrategy\DepartmentManager;

use Illuminate\Support\Arr;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyValidator;
use Modules\Requisition\Helpers\RuleHelper;
use Modules\Requisition\Http\Rules\UniqueStrategyForApprover;

class ValidatorService implements StrategyValidator
{
     private int $approverId;
     private const APPROVER_TYPE = 'role';

     public function __construct(private RolePermissionGatewayInterface $rolePermissionGateway) {}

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
                    RuleHelper::isRole($this->getDepartmentManagerRole()),
               ],

               'assignment_strategy_id' => [
                    new UniqueStrategyForApprover($this->approverId, self::APPROVER_TYPE)
               ]
          ];
     }

     private function getDepartmentManagerRole(): string
     {
          return $this->rolePermissionGateway->getLabelForDepartmentManagerRole();
     }
}
