<?php

namespace Modules\User\Helper;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Filesystem\LocalFilesystemAdapter;

class FileHelper
{
     protected string $disk;

     public function __construct(string $disk = 'public')
     {
          $this->disk = $disk;
     }

     public function setDisk(string $disk): self
     {
          $this->disk = $disk;
          return $this;
     }

     public function storage(): Filesystem|LocalFilesystemAdapter
     {
          return Storage::disk($this->disk);
     }

     public function upload(UploadedFile $file, string $path = ''): string
     {
          return $file->store($path, $this->disk) ??
               throw new \Exception("Failed to upload file: {$file->getClientOriginalName()}");
     }

     public function put(string $content, string $path = 'a'): bool
     {
          return $this->storage()->put($path, $content);
     }

     public function delete(string $filePath): bool
     {
          return $this->storage()->delete($filePath);
     }

     public function deleteMany(array $filePaths): bool
     {
          return $this->storage()->delete($filePaths);
     }

     public function exists(string $filePath): bool
     {
          return $this->storage()->exists($filePath);
     }

     public function url(string $filePath): string
     {
          return $this->storage()->url($filePath);
     }

     public function download(string $filePath, ?string $name = null)
     {
          return $this->storage()->download($filePath, $name);
     }

     public function uploadAndDeleteOld(UploadedFile $file, ?string $oldPath,  string $path = ''): string
     {
          $uploadedPath = $this->upload($file, $path);

          if (!is_null($oldPath)) $this->delete($oldPath);

          return $uploadedPath;
     }
}
