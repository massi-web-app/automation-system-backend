<?php

namespace Modules\Product\Helper;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductHelper
{

    public static function uploadFile(Request $request, string $inputName, string $path = 'uploads', string $fileName = null, string $disk = null): ?string
    {
        if ($request->hasFile($inputName) && $request->file($inputName)->isValid()) {
            $file = $request->file($inputName);
            $extension = $file->getClientOriginalExtension();

            $name = $fileName
                ? Str::slug($fileName) . '-' . time() . '.' . $extension
                : Str::random(20) . '-' . time() . '.' . $extension;

            Storage::disk($disk)->put($name, $request->file($inputName)->getContent());

            return $name;
        }

        return null;
    }

    public static function removeImage(string $disk, string $fileName)
    {
        if (Storage::disk($disk)->exists($fileName)) {
            Storage::disk($disk)->delete($fileName);
        }
    }
}
