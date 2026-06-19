<?php

namespace Modules\Product\TransformerData\StepsData;


class ProductAttributeStepData
{
    public function __construct(
        public array $general_attributes = [],
        public array $specific_attributes = []
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            general_attributes: data_get($data, 'general_attributes', []),
            specific_attributes: data_get($data, 'specification_attributes', []),
        );
    }

    public function toArray(): array
    {
        return [
            'general_attributes' => $this->general_attributes,
            'specific_attributes' => $this->specific_attributes,
        ];
    }

    public function getAttributes(int $index): array
    {
        return array_merge(
            $this->prepareGeneralAttribute(),
            $this->prepareSerialAttribute($index)
        );
    }

    private function prepareGeneralAttribute(): array
    {
        $result = [];

        foreach ($this->general_attributes as $id => $value) {
            $result[] = [
                'product_attribute_id' => $id,
                'value' => $value,
                'serial_item_index' => null
            ];
        }
        return $result;
    }

    private function prepareSerialAttribute(int $index): array
    {
        $result = [];
        $positionIndexes = [];

        foreach ($this->specific_attributes as $id => $items) {


            foreach ($items as $position => $value) {

                if (!isset($positionIndexes[$position])) {
                    $index++;
                    $positionIndexes[$position] = $index;
                }

                $result[] = [
                    'product_attribute_id' => $id,
                    'value' => $value,
                    'serial_item_index' => $positionIndexes[$position]
                ];
            }
        }

        return $result;
    }
}
