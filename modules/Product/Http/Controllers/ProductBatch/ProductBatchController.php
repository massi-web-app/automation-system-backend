<?php

namespace Modules\Product\Http\Controllers\ProductBatch;

use Modules\Core\Controllers\BaseController;
use Modules\Product\Actions\ProductBatch\AddItemAction;
use Modules\Product\Actions\ProductBatch\DeleteItemAction;
use Modules\Product\Actions\ProductBatch\DestroyAction;
use Modules\Product\Actions\ProductBatch\UpdateGeneralAction;
use Modules\Product\Actions\ProductBatch\UpdateItemAction;
use Modules\Product\DTOs\ProductSerialItemDTO;
use Modules\Product\Http\Requests\ProductBatch\AddItemRequest;
use Modules\Product\Http\Requests\ProductBatch\DeleteItemRequest;
use Modules\Product\Http\Requests\ProductBatch\UpdateDamagedQuantityRequest;
use Modules\Product\Http\Requests\ProductBatch\UpdateGeneralRequest;
use Modules\Product\Http\Requests\ProductBatch\UpdateItemRequest;
use Modules\Product\Models\ProductBatch;

final class ProductBatchController extends BaseController
{

     public function addItem(AddItemRequest $request, ProductBatch $batch, AddItemAction $action)
     {

          $action->execute(
               $request->validated('attributes'),
               $batch
          );

          return $this->success(null, 'add item successful');
     }

     public function deleteItem(DeleteItemRequest $request, DeleteItemAction $action)
     {
          $action->execute(
               $request->validated('product_id'),
               $request->validated('product_batch_id'),
               $request->validated('serial_items')
          );

          return $this->success(null, 'delete successful');
     }

     public function updateItem(UpdateItemRequest $request, UpdateItemAction $action)
     {

          $serialItemIndex = ProductSerialItemDTO::fromArray($request->except('attributes'));

          $action->execute(
               $serialItemIndex,
               $request->validated('attributes')
          );

          return $this->success(null, 'update successful');
     }

     public function updateGeneralAttribute(UpdateGeneralRequest $request, UpdateGeneralAction $action)
     {
          $action->execute(
               $request->validated('product_id'),
               $request->validated('product_batch_id'),
               $request->validated('attributes'),
          );

          return $this->success(null, 'update successful');
     }

     public function destroy(ProductBatch $batch, DestroyAction $action)
     {
          $action->execute($batch);

          return $this->success(null, 'delete successful');
     }

     public function updateDamagedQuantity(ProductBatch $batch, UpdateDamagedQuantityRequest $request)
     {
          match ($request->validated('action')) {
               'increase' => $batch->increaseDamagedQuantity($request->validated('quantity')),
               'decrease' => $batch->decreaseDamagedQuantity($request->validated('quantity'))
          };

          $batch->save();

          return $this->success(null, 'update successful');
     }
}
