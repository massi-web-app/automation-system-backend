<?php

declare(strict_types=1);

namespace Modules\Product\Http\Controllers\ProductAttributeOption;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Http\Requests\ProductAttributeOptionRequests\StoreProductAttributeOptionRequest;
use Modules\Product\Services\ProductAttributeOptionService\ProductAttributeOptionService;
use Throwable;

final class ProductAttributeOptionController extends BaseController
{

    public function __construct(protected ProductAttributeOptionService $productAttributeOptionService)
    {

    }

    public function list(Request $request): JsonResponse
    {
        $result_search = $this->productAttributeOptionService->searchOption($request->get('name'));

        return $this->success($result_search, 'list of product attribute options');
    }


    public function store(StoreProductAttributeOptionRequest $request): JsonResponse
    {
        try {
            $dataValidated = $request->validated();

            $option_created = $this->productAttributeOptionService->storeNewOption($dataValidated);

            return $this->success([
                'option_created' => $option_created
            ], 'New product attribute option created successfully.');

        } catch (Throwable $exception) {
            return $this->error($exception->getMessage());
        }

    }


}
