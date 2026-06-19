<?php

namespace Modules\Product\Http\Controllers\ProductAttribute;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Product\Models\ProductCategory;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Models\ProductAttribute;
use Modules\Product\Actions\CategoryAttribute\DetachAction;
use Modules\Product\Actions\CategoryAttribute\DetachInfoAction;
use Modules\Product\Http\Requests\CategoryAttribute\DetachRequest;

final class CategoryAttributeController extends BaseController
{

    public function detachInfo(ProductCategory $category, ProductAttribute $attribute, DetachInfoAction $action)
    {
        $result = $action->execute($category, $attribute);

        return $this->success($result);
    }

    public function detach(DetachRequest $request, ProductCategory $category, ProductAttribute $attribute, DetachAction $action)
    {
        $action->execute($category, $attribute);

        return $this->success(null, 'detach successful');
    }
}
