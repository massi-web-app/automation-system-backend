<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Http\Requests\RequisitionSetting\StoreRequest;
use Modules\Requisition\Http\Resources\RequisitionSetting\SettingResource;
use Modules\Requisition\Models\RequisitionSetting;
use Modules\Requisition\Repositories\RequisitionSetting\RequisitionSettingRepository;
use Modules\Requisition\Validators\RequisitionSetting\DeletionValidator;

class RequisitionSettingController extends BaseController
{

    public function __construct(
        private RequisitionSettingRepository $repository,
    ) {}

    public function index(): JsonResponse
    {
        $settings = $this->repository->get();

        return $this->success(SettingResource::collection($settings));
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $this->repository->create($request->validated());
        return $this->success(null, 'create setting successful', Response::HTTP_CREATED);
    }

    public function destroy(RequisitionSetting $setting, DeletionValidator $validator)
    {
        $validator->validate($setting);

        $setting->delete();

        return $this->success(null, 'delete successful');
    }
}
