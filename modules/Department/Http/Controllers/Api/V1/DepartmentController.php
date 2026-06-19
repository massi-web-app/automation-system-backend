<?php

namespace Modules\Department\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Modules\Department\Actions\DestroyDepartmentAction;
use Modules\Department\Models\Department;
use Modules\Department\Traits\ApiResponse;
use Modules\Department\Services\DepartmentService;
use Modules\Department\Http\Resources\DepartmentResource;
use Modules\Department\Http\Requests\StoreDepartmentRequest;
use Modules\Department\Http\Requests\UpdateDepartmentRequest;

class DepartmentController extends Controller
{
    use ApiResponse;

    public function __construct(
        private DepartmentService $service,
    ) {}

    public function index()
    {
        $departments = $this->service->getAll();
        return $this->successResponse(
            DepartmentResource::collection($departments)
        );
    }

    public function show(Department $department)
    {
        $department->load('parent', 'children');

        return $this->successResponse(
            new DepartmentResource($department)
        );
    }

    public function store(StoreDepartmentRequest $request)
    {
        $department = $this->service->store($request->validated());
        $department->load('parent');

        return $this->successResponse(
            new DepartmentResource($department),
            code: 201
        );
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $this->service->update(
            $department,
            $request->validated()
        );

        return $this->successResponse(message: 'update success');
    }

    public function destroy(Department $department, DestroyDepartmentAction $action)
    {
        $action->execute($department);

        return $this->successResponse(message: 'delete success');
    }
}
