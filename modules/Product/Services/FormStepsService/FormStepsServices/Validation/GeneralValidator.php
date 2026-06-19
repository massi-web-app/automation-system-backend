<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation;

use Illuminate\Support\Collection;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\General\ImageChecker;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\General\NullChecker;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\General\RequireChecker;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\General\SelectableChecker;

class GeneralValidator
{
     public function __construct(
          private RequireChecker $requireChecker,
          private SelectableChecker $selectableChecker,
          private NullChecker $nullChecker,
          private ImageChecker $imageChecker,
     ) {}

     public function validate(array $input, Collection $productAttributes): array
     {

          if ($productAttributes->isEmpty()) return [];

          $this->requireChecker->check($input, $productAttributes);

          $i = 1;
          foreach ($input as $id => $value) {

               $attribute = $productAttributes->find($id);

               $this->nullChecker->check($attribute, $i++);
               
               $this->imageChecker->check($attribute, $value);

               if ($attribute->selectedOptions->isNotEmpty()) {
                    $this->selectableChecker->check($attribute, $value);
               };
          }

          return $input;
     }
}
