<?php

namespace Modules\Product\Services\ProductService;

use Illuminate\Support\Facades\DB;
use Modules\Product\Http\Requests\Product\ListProductsRequest;
use Modules\Product\Http\Resources\GroupedProductResourceCollection;
use Modules\Product\Repositories\ProductResultRepository;

class ProductListService
{

    public function __construct(protected ProductResultRepository $productResultRepository)
    {

    }

    public function getPaginatedProduct(ListProductsRequest $request)
    {

        $queryProcessResult = $this->productResultRepository->getProductResult();

        if ($request->has('product_category_id')) {
            $queryProcessResult->where('product_category_id', $request->product_category_id);
        }

        $queryProcessResult->orderBy('p.id');

        //calculate
        $perPage = $request->get('per_page', 20);
        $page = $request->get('page', 1);
        $offset = ($page - 1) * $perPage;

        $total = $queryProcessResult->count(DB::raw('DISTINCT p.id'));
        $results = $queryProcessResult->offset($offset)->limit($perPage)->get();

        // Process results with attributes
        $processedResults = $this->processResultsWithAttributes($results);

        $collection = new GroupedProductResourceCollection($processedResults);

        return $collection->response($request)->getData(true) + [
                'meta' => [
                    'total' => $total,
                    'per_page' => $perPage,
                    'current_page' => $page,
                    'last_page' => ceil($total / $perPage),
                    'total_batches' => collect($processedResults)->sum('batches_count'),
                ]
            ];

    }

    private function processResultsWithAttributes($results)
    {
        if ($results->isEmpty()) {
            return collect();
        }

        $productIds = $results->pluck('product_id')->toArray();

        $attributes = $this->productResultRepository->processResultsWithAttributes($productIds);


        return $results->map(function ($item) use ($attributes) {
            // Parse batches data
            $batchesData = [];
            if ($item->batches_data) {
                $batches = explode('|||', $item->batches_data);
                foreach ($batches as $batch) {
                    $batchData = json_decode($batch, true);
                    if ($batchData) {
                        $batchId = $batchData['id'];


                        // Add attributes for this batch
                        $batchAttributes = $attributes->get($item->product_id, collect())
                            ->get($batchId, collect());

                        $batchData['attributes'] = $this->formatBatchAttributes($batchAttributes);
                        $batchesData[] = $batchData;
                    }
                }
            }

            return (object)[
                'product_id' => $item->product_id,
                'product_title' => $item->product_title,
                'min_stock_alert' => $item->min_stock_alert,
                'category_title' => $item->category_title,
                'unit_name' => $item->unit_name,
                'unit_symbol' => $item->unit_symbol,
                'batches_count' => $item->batches_count,
                'batches' => $batchesData,
                'product_created_at' => $item->product_created_at,
                'product_updated_at' => $item->product_updated_at,
            ];
        });

    }

    private function formatBatchAttributes($attributes): array
    {
        if ($attributes->isEmpty()) {
            return [];
        }

        $formatted = [];

        foreach ($attributes as $attr) {
            $attrId = $attr->product_attribute_id;

            if (!isset($formatted[$attrId])) {
                $formatted[$attrId] = [
                    'name' => $attr->attribute_name,
                    'values' => []
                ];
            }

            $valueData = ['value' => $attr->value];
            if ($attr->serial_item_index !== null) {
                $valueData['serial_index'] = $attr->serial_item_index;
            }

            $formatted[$attrId]['values'][] = $valueData;
        }

        return array_values($formatted);
    }


}
