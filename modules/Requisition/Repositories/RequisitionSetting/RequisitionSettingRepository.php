<?php

namespace Modules\Requisition\Repositories\RequisitionSetting;

use Modules\Requisition\Enums\ScheduleTypeEnum;
use Modules\Requisition\Models\RequisitionSetting;
use Modules\Requisition\Repositories\AbstractRepository;

class RequisitionSettingRepository extends AbstractRepository
{

    public function __construct(RequisitionSetting $model)
    {
        parent::__construct($model);
    }

    public function whereScheduleType(string|ScheduleTypeEnum $type): static
    {

        $this->query->where('schedule_type', $type);
        return $this;
    }

    public function wherePayload(mixed $start, mixed $end): static
    {

        $this->query
            ->where('payload->start', $start)
            ->where('payload->end', $end);

        return $this;
    }

    public function updateOrCreate(array $matchAttribute, array $data)
    {
        return $this->model->updateOrCreate($matchAttribute, $data);
    }
}
