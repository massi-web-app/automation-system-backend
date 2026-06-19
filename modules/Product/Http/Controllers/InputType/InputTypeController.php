<?php

namespace Modules\Product\Http\Controllers\InputType;

use Illuminate\Http\JsonResponse;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Http\Resources\InputTypeResource;
use Modules\Product\Services\InputTypeService\InputTypeService;

class InputTypeController extends BaseController
{

    public function __construct(protected InputTypeService $inputTypeService) {}

    public function list(): JsonResponse
    {
        $listOfInputTypesTheSystems = $this->inputTypeService->activeList();
        return $this->success(InputTypeResource::collection($listOfInputTypesTheSystems), 'list of input type the systems');
    }
}
