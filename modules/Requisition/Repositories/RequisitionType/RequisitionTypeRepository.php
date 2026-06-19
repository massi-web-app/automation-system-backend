<?php

namespace Modules\Requisition\Repositories\RequisitionType;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Models\RequisitionType;
use Modules\Requisition\Repositories\AbstractRepository;

class RequisitionTypeRepository extends AbstractRepository
{

    public function __construct(RequisitionType $model)
    {
        parent::__construct($model);
    }

    public function forceDelete(?RequisitionType $type)
    {
        return is_null($type) ?
            $this->query->forceDelete() :
            $type->forceDelete();
    }

    public function hasAccessibleTemplatesFor(Model $user): static
    {
        $this->query
            ->withWhereHas(
                'templates',
                fn($templateQuery) =>
                $templateQuery
                    ->whereHas(
                        'accesses',
                        fn($access) => $access->availableTo($user)
                    )
                    ->orWhereHas(
                        'requisitionType.accesses',
                        fn($access) => $access->availableTo($user)
                    )
            );

        return $this;
    }
}
