<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\Product;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;

class ProductRepository extends AbstractRepository
{
    public function __construct(Product $product)
    {
        parent::__construct($product);
    }

    public function listProductInventory()
    {

        return $this->query
            ->with([
                'category',
                'productAttributes',
                'batches' => function ($query) {
                    $query->orderBy('entry_date', 'desc')
                        ->with([
                            'user.colleague',
                            'units.unit:id,name,symbol',
                            'attributeValues' => function ($query) {
                                $query->with([
                                    'attribute:id,name,is_selectable,is_general,input_type_id',
                                    'attribute.inputType',
                                    'selectedOption:id,name'
                                ]);
                                $query->withCount('childComposition');
                                $query->withExists('parentComposition');

                                $query->withExists(['batch as has_pending_receipt' => function ($q) {
                                    $q->whereHas('receiptItems.receipt', function ($r) {
                                        $r->where('status', Receipt::STATUS_PENDING);
                                    });
                                }]);

                                $query->addSelect([
                                    'has_exit_receipt' => ReceiptItem::query()
                                        ->whereColumn('receipt_items.product_id', 'product_attribute_values.product_id')
                                        ->whereColumn('receipt_items.product_batch_id', 'product_attribute_values.product_batch_id')
                                        ->whereColumn('receipt_items.serial_item_index', 'product_attribute_values.serial_item_index')
                                        ->whereHas('receipt', function ($r) {
                                            $r->where('status', Receipt::STATUS_PENDING);
                                        })
                                        ->selectRaw('1')
                                        ->limit(1),
                                    'holder_name' => ReceiptItem::query()
                                        ->whereColumn('receipt_items.product_id', 'product_attribute_values.product_id')
                                        ->whereColumn('receipt_items.product_batch_id', 'product_attribute_values.product_batch_id')
                                        ->whereColumn('receipt_items.serial_item_index', 'product_attribute_values.serial_item_index')
                                        ->join('receipts', 'receipts.id', '=', 'receipt_items.receipt_id')
                                        ->leftJoin('colleagues', function ($join) {
                                            $join->on('colleagues.id', '=', 'receipts.recipient_id')
                                                ->where('receipts.recipient_type', '=', 'colleague');
                                        })
                                        ->leftJoin('departments', function ($join) {
                                            $join->on('departments.id', '=', 'receipts.recipient_id')
                                                ->where('receipts.recipient_type', '=', 'department');
                                        })
                                        ->whereIn('receipts.status', [Receipt::STATUS_PENDING, Receipt::STATUS_SIGNED])
                                        ->where('receipts.recipient_generation_type', Receipt::RECIPIENT_GENERATE_TYPE)
                                        ->whereNull('returned_at')
                                        ->selectRaw("COALESCE(CONCAT(colleagues.first_name, ' ', colleagues.last_name), departments.title)")
                                        ->limit(1)
                                ]);
                            },
                            'receiptItems.receipt:id,status,created_at,updated_at,receipt_number'
                        ]);
                },
                'baseProductUnit.unit:id,name,symbol'
            ]);
    }

    public function whereCategory(int $categoryId)
    {
        $this->query->where('product_category_id', $categoryId);
        return $this;
    }

    public function whereInCategory(array $categoryIds)
    {
        $this->query->whereIn('product_category_id', $categoryIds);
        return $this;
    }
}
