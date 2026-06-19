<?php

namespace Modules\Product\Repositories;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Product\Models\Product;

class ProductResultRepository extends AbstractRepository
{
    public function __construct(Product $product)
    {
        parent::__construct($product);
    }

    public function getProductResult(): Builder
    {
        return DB::table('product_batches as pb')
            ->join('products as p', 'pb.product_id', '=', 'p.id')
            ->join('product_categories as pc', 'p.product_category_id', '=', 'pc.id')
            ->leftJoin('product_units as pu', function ($join) {
                $join->on('p.id', '=', 'pu.product_id')
                    ->where('pu.is_base_unit', true);
            })
            ->leftJoin('units as u', 'pu.unit_id', '=', 'u.id')
            ->select([
                'p.id as product_id',
                'p.title as product_title',
                'p.min_stock_alert',
                'p.created_at as product_created_at',
                'p.updated_at as product_updated_at',
                'pc.title as category_title',
                'u.name as unit_name',
                'u.symbol as unit_symbol',

                // Batch aggregations
                DB::raw('COUNT(pb.id) as batches_count'),
                DB::raw('SUM(pb.quantity) as total_batch_quantity'),
                DB::raw('GROUP_CONCAT(
                    JSON_OBJECT(
                        "id", pb.id,
                        "quantity", pb.quantity,
                        "created_at", pb.created_at,
                        "updated_at", pb.updated_at
                    )
                    SEPARATOR "|||"
                ) as batches_data')
            ])
            ->groupBy([
                'p.id', 'p.title', 'p.min_stock_alert',
                'p.created_at', 'p.updated_at', 'pc.title', 'u.name', 'u.symbol'
            ]);

    }


    public function processResultsWithAttributes(array $productIds): Collection
    {
        return DB::table('product_attribute_values as pav')
            ->join('product_attributes as pa', 'pav.product_attribute_id', '=', 'pa.id')
            ->whereIn('pav.product_id', $productIds)
            ->select([
                'pav.product_id',
                'pav.product_batch_id',
                'pav.product_attribute_id',
                'pav.value',
                'pav.serial_item_index',
                'pa.name as attribute_name',
            ])
            ->get()
            ->groupBy(['product_id', 'product_batch_id']);

    }

}
