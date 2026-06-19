<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Product\DTOs\ProductSerialItemDTO;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductAttribute;
use Modules\Product\Repositories\ProductAttributeRepository;
use Modules\Product\Repositories\ProductRepository;
use Modules\Product\Services\ProductAttributeValueService\ProductAttributeValueService;
use Modules\Product\Services\ProductCategoryAttributeService\ProductCategoryAttributeService;

class ValidAttributeValueForProductRule implements ValidationRule
{

    private Product $product;
    private ?ProductAttribute $productAttribute;
    private string $inputValue;
    private int $inputAttributeId;

    public function __construct(
        private ProductSerialItemDTO $productSerialItemDTO,
        private ProductRepository $productRepository,
        private ProductAttributeRepository $productAttributeRepository,
        private ProductAttributeValueService $attributeValueService,
        private ProductCategoryAttributeService $categoryAttributeService,
    ) {}

    public static function make(ProductSerialItemDTO $productSerialItemDTO): self
    {
        return app(self::class, compact('productSerialItemDTO'));
    }

    public function validate(string $attribute, mixed $item, Closure $fail): void
    {
        $this->setProperty($item);

        if ($this->checkExistsProductAttribute($fail)) return;

        if ($this->checkProductAttributeBelongsToProduct($fail)) return;

        if ($this->checkUniqueItem($fail)) return;

        $this->checkSelectItem($fail);
    }

    private function setProperty(array $item)
    {
        $this->inputValue = $item['value'];
        $this->inputAttributeId = $item['attribute_id'];
        $this->product = $this->productRepository->find($this->productSerialItemDTO->productId);
        $this->productAttribute = $this->productAttributeRepository->find($item['attribute_id']);
    }

    private function makeMessage(string $key, array $replace = []): string
    {
        return trans('products::validation.' . $key, $replace);
    }

    private function checkExistsProductAttribute(Closure $fail): bool
    {
        if (!is_null($this->productAttribute)) return false;
        $fail($this->makeMessage(
            'product_attribute_not_found',
            ['id' => $this->inputValue]
        ));
        return true;
    }

    private function checkProductAttributeBelongsToProduct(Closure $fail): bool
    {
        if ($this->categoryAttributeService
            ->isCategoryRelatedToAttribute($this->product->product_category_id, $this->inputAttributeId)
        ) return false;

        $fail($this->makeMessage(
            'attribute_not_belongs_to_product',
            ['attribute' => $this->productAttribute->name, 'product' => $this->product->title]
        ));
        return true;
    }

    private function checkUniqueItem(Closure $fail): bool
    {
        if (!$this->productAttribute->isUnique()) return false;

        if (!$this->attributeValueService->existsValueForAttribute($this->inputValue, $this->inputAttributeId)) return false;

        $fail($this->makeMessage(
            'attribute_value_must_be_unique',
            ['attribute' => $this->productAttribute->name, 'value' => $this->inputValue]
        ));

        return true;
    }

    private function checkSelectItem(Closure $fail): bool
    {
        if (!$this->productAttribute->isSelectable()) return false;

        if ($this->productAttribute->hasSelectOption((int)$this->inputValue)) return false;

        $fail($this->makeMessage(
            'invalid_selectable_attribute_value',
            ['attribute' => $this->productAttribute->name, 'value' => $this->inputValue]
        ));
        return true;
    }
}
