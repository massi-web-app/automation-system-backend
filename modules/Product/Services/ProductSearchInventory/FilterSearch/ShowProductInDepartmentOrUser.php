<?php

namespace Modules\Product\Services\ProductSearchInventory\FilterSearch;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Product\Contracts\Search\SearchFilterInterface;
use Modules\Product\Models\ProductAttributeValue;
use Modules\Product\Models\Receipt;

class ShowProductInDepartmentOrUser implements SearchFilterInterface
{


    public function apply(Builder $query, Request $request): Builder
    {
        if (!$request->filled('department_id')) {
            return $query;
        }

        $departmentId = $request->department_id;

        return $query
            // FILTER PRODUCTS
            ->whereHas('batches.attributeValues', function (Builder $attributeQuery) use ($departmentId) {

                $attributeQuery->whereExists(function ($q) use ($departmentId) {

                    $q->selectRaw(1)
                        ->from('receipt_items')
                        ->join(
                            'receipts',
                            'receipts.id',
                            '=',
                            'receipt_items.receipt_id'
                        )
                        ->whereColumn(
                            'receipt_items.product_id',
                            'product_attribute_values.product_id'
                        )
                        ->whereColumn(
                            'receipt_items.product_batch_id',
                            'product_attribute_values.product_batch_id'
                        )
                        ->whereRaw(
                            '(
                            receipt_items.serial_item_index = product_attribute_values.serial_item_index
                            OR (
                                receipt_items.serial_item_index IS NULL
                                AND product_attribute_values.serial_item_index IS NULL
                            )
                        )'
                        )
                        ->whereNull('receipt_items.returned_at')
                        ->where('receipts.recipient_type', Receipt::RECIPIENT_TYPE_DEPARTMENT)
                        ->where('receipts.recipient_id', $departmentId);
                });
            })

            // LOAD MATCHING BATCHES + ATTRIBUTE VALUES
            ->with([
                'batches' => function ($batchQuery) use ($departmentId) {

                    $batchQuery
                        ->with(['user','units'])
                        ->whereHas('attributeValues', function ($attributeQuery) use ($departmentId) {

                            $attributeQuery->whereExists(function ($q) use ($departmentId) {

                                $q->selectRaw(1)
                                    ->from('receipt_items')
                                    ->join(
                                        'receipts',
                                        'receipts.id',
                                        '=',
                                        'receipt_items.receipt_id'
                                    )
                                    ->whereColumn(
                                        'receipt_items.product_id',
                                        'product_attribute_values.product_id'
                                    )
                                    ->whereColumn(
                                        'receipt_items.product_batch_id',
                                        'product_attribute_values.product_batch_id'
                                    )
                                    ->whereRaw(
                                        '(
                                        receipt_items.serial_item_index = product_attribute_values.serial_item_index
                                        OR (
                                            receipt_items.serial_item_index IS NULL
                                            AND product_attribute_values.serial_item_index IS NULL
                                        )
                                    )'
                                    )
                                    ->whereNull('receipt_items.returned_at')
                                    ->where('receipts.recipient_type', Receipt::RECIPIENT_TYPE_DEPARTMENT)
                                    ->where('receipts.recipient_id', $departmentId);
                            });
                        })
                        ->with([
                            'attributeValues' => function ($attributeQuery) use ($departmentId) {

                                $attributeQuery
                                    ->whereExists(function ($q) use ($departmentId) {

                                        $q->selectRaw(1)
                                            ->from('receipt_items')
                                            ->join(
                                                'receipts',
                                                'receipts.id',
                                                '=',
                                                'receipt_items.receipt_id'
                                            )
                                            ->whereColumn(
                                                'receipt_items.product_id',
                                                'product_attribute_values.product_id'
                                            )
                                            ->whereColumn(
                                                'receipt_items.product_batch_id',
                                                'product_attribute_values.product_batch_id'
                                            )
                                            ->whereRaw(
                                                '(
                                                receipt_items.serial_item_index = product_attribute_values.serial_item_index
                                                OR (
                                                    receipt_items.serial_item_index IS NULL
                                                    AND product_attribute_values.serial_item_index IS NULL
                                                )
                                            )'
                                            )
                                            ->whereNull('receipt_items.returned_at')
                                            ->where('receipts.recipient_type', Receipt::RECIPIENT_TYPE_DEPARTMENT)
                                            ->where('receipts.recipient_id', $departmentId);
                                    });

                            }
                        ]);
                }
            ]);
    }



    public function handles(): array
    {
        return ['department_id'];
    }

}
