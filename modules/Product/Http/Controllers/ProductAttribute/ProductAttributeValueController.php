<?php


namespace Modules\Product\Http\Controllers\ProductAttribute;

use Illuminate\Support\Facades\Storage;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Http\Resources\ProductAttributeValue\AttributeValueLogResource;
use Modules\Product\Models\ProductAttributeValue;

class ProductAttributeValueController extends BaseController
{

    public function image(ProductAttributeValue $imageAttributeValue)
    {

        /** @var \Illuminate\Filesystem\FilesystemAdapter $storage */
        $storage = Storage::disk('image_attributes');

        $imagePath = $imageAttributeValue->value;

        if (!$storage->exists($imagePath)) {
            return $this->error('فایل پیدا نشد', 500);
        }

        $stream = $storage->readStream($imagePath);
        $type = $storage->mimeType($imagePath);


        return response()->stream(
            function () use ($stream) {
                fpassthru($stream);
            },
            200,
            [
                'Content-type' => $type,
                'Content-Disposition' => 'inline'
            ]
        );
    }

    public function logs(ProductAttributeValue $attributeValue)
    {
        $valueLogs = $attributeValue->valueLogs()
            ->with(['receipt', 'changedBy'])
            ->latest()
            ->paginate(20);

        return $this->paginatedResource(AttributeValueLogResource::collection($valueLogs));
    }
}
