<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Service\ActionType\ActionTypeService;
use Modules\Requisition\Http\Resources\ActionType\ActionTypeResource;

class ActionTypeController extends BaseController
{
    public function __construct(
        protected ActionTypeService $service
    ) {}

    public function index()
    {
        $actionTypes = $this->service->getAll();

        return $this->success(
            ActionTypeResource::collection($actionTypes)
        );
    }
}
