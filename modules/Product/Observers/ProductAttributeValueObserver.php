<?php

namespace Modules\Product\Observers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Storage;
use Modules\Product\Models\ProductAttributeValue;
use Modules\Product\Models\ProductAttributeValueLog;

class ProductAttributeValueObserver
{



    /**
     * Handle the Requisition "created" event.
     */
    public function created(ProductAttributeValue $attributeValue): void
    {
        if (Context::has('attribute_value_receipt_id')) {
            ProductAttributeValueLog::create([
                'receipt_id' => Context::get('attribute_value_receipt_id'),
                'attribute_value_id' => $attributeValue->id,
                'old_value' => null,
                'new_value' => $attributeValue->value,
                'changed_by' => Auth::id(),
            ]);
        }
    }

    /**
     * Handle the ProductAttributeValue "updated" event.
     */
    public function updated(ProductAttributeValue $attributeValue): void
    {
        ProductAttributeValueLog::create([
            'receipt_id' => Context::get('attribute_value_receipt_id'),
            'attribute_value_id' => $attributeValue->id,
            'old_value' => $attributeValue->getOriginal('value'),
            'new_value' => $attributeValue->value,
            'changed_by' => Auth::id(),
        ]);
    }

    public function updating(ProductAttributeValue $attributeValue): void
    {
        if (!$attributeValue->isDirty('value')) return;

        if (!$attributeValue->isTypeImage()) return;

        Storage::disk('image_attributes')->delete($attributeValue->getOriginal('value'));
    }

    /**
     * Handle the ProductAttributeValue "deleted" event.
     */
    public function deleted(ProductAttributeValue $attributeValue): void
    {
        if (!$attributeValue->isTypeImage()) return;

        Storage::disk('image_attributes')->delete($attributeValue->value);
    }

    /**
     * Handle the ProductAttributeValue "restored" event.
     */
    public function restored(ProductAttributeValue $attributeValue): void
    {
        //
    }

    /**
     * Handle the ProductAttributeValue "force deleted" event.
     */
    public function forceDeleted(ProductAttributeValue $attributeValue): void
    {
        //
    }
}
