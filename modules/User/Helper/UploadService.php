<?php

namespace Modules\User\Helper;

use Illuminate\Support\Facades\Storage;

class UploadService
{
    public static function upload($request, string $key, string $folder, string $path = null): string
    {
        if (!empty($path) && Storage::disk($folder)->exists($path)) {
            Storage::disk($folder)->delete($path);
        }

        return $request->file($key)
            ->store('', $folder);
    }
}
