<?php

namespace Modules\Requisition\Helpers;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Unique;
use Modules\Requisition\Constants\StepConst;
use Modules\Requisition\Constants\StrategyConst;
use Modules\Requisition\Constants\TemplateConst;
use Modules\Requisition\Constants\TemplateStepConst;

class RuleHelper
{

     public static function uniqueStepOrderPerTemplate($templateId): Unique
     {
          return Rule::unique(TemplateStepConst::TABLE)
               ->where(fn($query) => $query->where(TemplateStepConst::TEMPLATE_ID, $templateId));
     }

     public static function existsInTemplate(string $type = 'id'): Exists
     {
          return Rule::exists(TemplateConst::TABLE, $type);
     }

     public static function existsInStrategy(string $type = 'id'): Exists
     {
          return Rule::exists(StrategyConst::TABLE, $type);
     }

     public static function uniqueStrategyPerApproverInSteps($approverId, $approverType): Unique
     {
          return Rule::unique(StepConst::TABLE, StepConst::STRATEGY_ID)
               ->where(
                    function ($query) use ($approverId, $approverType) {
                         $query->where('approver_id', $approverId);
                         $query->where('approver_type', $approverType);
                    }
               );
     }

     public static function isRole(?string $roleName = null): Exists
     {
          $ruleExists = Rule::exists('roles', 'id');

          if (!is_null($roleName)) {
               $ruleExists->where(fn($query) => $query->where('name', $roleName));
          }

          return $ruleExists;
     }
}
