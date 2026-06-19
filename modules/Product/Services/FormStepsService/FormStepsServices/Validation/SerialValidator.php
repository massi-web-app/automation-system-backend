<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation;

use Illuminate\Support\Collection;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\Serial\ImageChecker;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\Serial\NullChecker;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\Serial\QuantityChecker;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\Serial\RequireChecker;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\Serial\SelectableChecker;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\Serial\UniqueChecker;

class SerialValidator
{

     public function __construct(
          protected SelectableChecker $selectableChecker,
          protected UniqueChecker $uniqueChecker,
          protected QuantityChecker $quantityChecker,
          protected RequireChecker $requireChecker,
          protected NullChecker $nullChecker,
          protected ImageChecker $imageChecker,
     ) {}

     public function validate(array $input, Collection $attributes, int $quantity): array
     {
          if ($attributes->isEmpty()) return [];

          $this->requireChecker->check($input, $attributes);

          $i = 1;
          foreach ($input as $id => $items) {
               $attribute = $attributes->find($id);

               $this->nullChecker->check($attribute, $i++);

               $this->quantityChecker->check($attribute, $items, $quantity);

               $this->imageChecker->check($attribute, $items);

               if ($attribute->selectedOptions->isEmpty()) {
                    $this->uniqueChecker->check($attribute, $items);
               } else {
                    $this->selectableChecker->check($attribute, $items);
               }
          }

          return $input;
     }
}
