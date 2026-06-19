<?php

namespace Modules\Product\Http\Controllers\ProductComposition;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Actions\ProductComposition\GetLocationAction;
use Modules\Product\Http\Requests\ProductComposition\StoreRequest;
use Modules\Product\Actions\ProductComposition\GetSubProductAction;
use Modules\Product\Http\Resources\ProductComposition\BaseResource;
use Modules\Product\Http\Requests\ProductComposition\AssembleRequest;
use Modules\Product\Http\Requests\ProductComposition\DissembleRequest;
use Modules\Product\Actions\ProductComposition\CreateCompositionAction;
use Modules\Product\Http\Resources\ProductComposition\LocationResource;
use Modules\Product\Actions\ProductComposition\AssembleCompositionAction;
use Modules\Product\Http\Resources\ProductComposition\SubProductResource;
use Modules\Product\Actions\ProductComposition\DissembleCompositionAction;


final class ProductCompositionController extends BaseController
{
    public function store(StoreRequest $request, CreateCompositionAction $action): JsonResponse
    {
        $composition = $action->execute($request->validated());

        return $this->success(new BaseResource($composition));
    }

    public function assemble(AssembleRequest $request, AssembleCompositionAction $action): JsonResponse
    {
        $isSuccess = $action->execute($request->validated());

        return $isSuccess ?
            $this->success(null, 'assemble product is success') :
            $this->error('assemble product fail');
    }

    public function dissemble(DissembleRequest $request, DissembleCompositionAction $action): JsonResponse
    {
        $isSuccess = $action->execute(
            $request->validated('composition_id'),
            $request->validated('date_out')
        );

        return $isSuccess ?
            $this->success(null, 'dissemble product success') :
            $this->error('dissemble product fail');
    }

    public function subProduct(Request $request, GetSubProductAction $action): JsonResponse
    {
        $compositions = $action->execute(
            $request->integer('product'),
            $request->integer('index'),
            $request->query('filter'),
        );

        return $this->success(new SubProductResource($compositions));
    }

    public function location(Request $request, GetLocationAction $action)
    {
        $compositions = $action->execute(
            $request->integer('product'),
            $request->integer('index'),
            $request->query('filter'),
        );

        return $this->success(new LocationResource($compositions));
    }
}
