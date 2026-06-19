<?php

namespace Modules\Product\Services\InputTypeService;

use Illuminate\Support\Collection;
use Modules\Product\Enums\InputTypeEnum;
use Modules\Product\Repositories\InputTypeRepository;

class InputTypeService
{
    public function __construct(protected InputTypeRepository $inputTypeRepository) {}

    public function list(): Collection
    {
        return $this->inputTypeRepository->get();
    }

    public function activeList(): Collection
    {
        $activeInputEnums = InputTypeEnum::allActive();

        return $this->inputTypeRepository->whereInTitle($activeInputEnums)->get();
    }
}
