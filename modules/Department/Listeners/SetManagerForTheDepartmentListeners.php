<?php

namespace Modules\Department\Listeners;

use Modules\Department\Services\DepartmentService;

class SetManagerForTheDepartmentListeners
{
    public function __construct(protected DepartmentService $departmentService) {}

    public function handle($event)
    {
        try {
            $this->departmentService->setManagerForTheDepartment($event->data);
        } catch (\Throwable $e) {
            $data = json_encode($event->data);
            throw new \Exception("Invalid data provide: `{$data}` in user-department-role listener");
        }
    }
}
