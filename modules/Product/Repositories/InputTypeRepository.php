<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\InputType;

class InputTypeRepository extends AbstractRepository
{
    public function __construct(InputType $inputType)
    {
        parent::__construct($inputType);
    }

    public function whereInTitle(array $enums): static
    {
        $this->query->whereIn('title', $enums);
        return $this;
    }
}
