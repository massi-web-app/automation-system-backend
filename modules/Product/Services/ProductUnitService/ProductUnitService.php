<?php

namespace Modules\Product\Services\ProductUnitService;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Modules\Product\Models\Unit;
use Modules\Product\Repositories\UnitRepository;

class ProductUnitService
{

    public function __construct(protected UnitRepository $productUnitRepository)
    {

    }


    public function store(array $data): Model
    {
        return $this->productUnitRepository->create($data);
    }

    public function update(Unit $unit, array $dataUnitValidated): Unit
    {
        $unit->update($dataUnitValidated);

        return $unit;
    }

    public function list(): Collection
    {
        return $this->productUnitRepository->orderBy('id','desc')->get();
    }


}
