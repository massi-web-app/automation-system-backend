<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Modules\Product\Models\ProductAttributeValue;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;

class ProductBatchResource extends JsonResource
{

    protected Collection $serialAttributes;
    protected Collection $generalAttributes;


    public function __construct($resource, $attributes)
    {
        $this->serialAttributes = $attributes->whereIn('is_general', false);
        $this->generalAttributes = $attributes->whereIn('is_general', true);
        return parent::__construct($resource);
    }

    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'batch_quantity' => $this->batch_quantity,
            'batch_status_quantity' => $this->batch_status_quantity,
            'damaged_quantity' => $this->damaged_quantity,
            'entry_date' => $this->entry_date,
            'user' => new UserResource($this->whenLoaded('user')),
            'units' => ProductUnitResource::collection($this->whenLoaded('units')),
            'attributes_by_serial' => $this->when($this->relationLoaded('attributeValues'), function () {
                return $this->groupAttributesBySerialIndex();
            }),

        ];
    }

    private function groupAttributesBySerialIndex(): array
    {
        $attributeValues = $this->attributeValues;


        $serialAttributeValues = $attributeValues->where('attribute.is_general', false);
        $generalAttributeValues = $attributeValues->where('attribute.is_general', true);

        $result = [];

        if ($serialAttributeValues->isNotEmpty()) {

            $deliveredSerials = $this->getDeliveredSerials();

            $serialGroups = $serialAttributeValues->groupBy('serial_item_index');

            foreach ($serialGroups as $index => $attrValues) {
                $firstAttrValue = $attrValues->first();
                $finalAttrValues = $this->getAllAttrValues($attrValues, $index);
                $result['serial_attributes'][] = [
                    'serial_item_index' => $index,
                    'is_delivered' => isset($deliveredSerials[$index]),
                    'attributes' => ProductAttributeValueResource::collection($finalAttrValues)->resolve(),
                    'count_child_composition' => $firstAttrValue->child_composition_count ?? 0,
                    'exist_parent_composition' => $firstAttrValue->parent_composition_exists ?? false,
                    'has_pending_receipt' => !empty($firstAttrValue->has_exit_receipt) ? 1 : 0,
                    'holder_name' => $firstAttrValue->holder_name,
                ];
            }

            if (isset($result['serial_attributes'])) {
                usort($result['serial_attributes'], function ($a, $b) {
                    return $a['serial_item_index'] <=> $b['serial_item_index'];
                });
            }
        }

        $finalGeneralAttrValues =  $this->getAllAttrValues($generalAttributeValues);

        if ($finalGeneralAttrValues->isNotEmpty()) {
            $result['general_attributes'] = ProductAttributeValueResource::collection($finalGeneralAttrValues)->resolve();
        }

        return $result;
    }

    private function getDeliveredSerials(): array
    {
        return ReceiptItem::query()
            ->where('product_batch_id', $this->id)
            ->whereNotNull('serial_item_index')
            ->whereNull('returned_at')
            ->whereHas('receipt', function ($query) {
                $query->where('recipient_generation_type', Receipt::RECIPIENT_GENERATE_TYPE);
                $query->where('status', Receipt::STATUS_SIGNED);
            })
            ->pluck('serial_item_index')
            ->flip()
            ->toArray();
    }

    private function getAllAttrValues(Collection $filledValues, ?string $index = null): Collection
    {
        $attributes = is_null($index) ? $this->generalAttributes : $this->serialAttributes;

        $notFilledAttributes = $attributes->whereNotIn(
            'id',
            $filledValues->pluck('product_attribute_id')
        );

        $notFilledAttributes->each(function ($attr) use ($filledValues, $index) {
            $attrValue =  new ProductAttributeValue([
                'id' => null,
                'value' => null,
                'product_attribute_id' => $attr->id,
                'serial_item_index' => $index,
            ]);
            $attrValue->setRelation('attribute', $attr);
            $filledValues->push($attrValue);
        });

        return $filledValues;
    }
}
