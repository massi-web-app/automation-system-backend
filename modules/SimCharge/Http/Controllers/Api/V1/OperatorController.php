<?php

namespace Modules\SimCharge\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Modules\Core\Traits\ApiResponse;
use Modules\SimCharge\Http\Resources\Operator\OperatorResource;
use Modules\SimCharge\Repositories\OperatorRepository;

class OperatorController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected OperatorRepository $repository,
    ) {}

    public function index(): JsonResponse
    {
        $operators = $this->repository->all();
        
        return $this->success(
            OperatorResource::collection($operators)
        );
    }
}
