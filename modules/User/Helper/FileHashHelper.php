<?php

namespace Modules\User\Helper;

use Illuminate\Support\Facades\Storage;

class FileHashHelper
{
     protected string $disk;
     protected string $algo;

     public function __construct(string $disk = 'public', string $algo = 'sha256')
     {
          $this->disk = $disk;
          $this->algo = $algo;
     }


     public function setDisk(string $disk): self
     {
          $this->disk = $disk;
          return $this;
     }


     public function setAlgo(string $algo): self
     {
          $this->algo = $algo;
          return $this;
     }

     public function makeHash(string $path): ?string
     {
          if (!Storage::disk($this->disk)->exists($path)) {
               return null;
          }

          $fullPath = Storage::disk($this->disk)->path($path);

          return hash_file($this->algo, $fullPath);
     }


     public function makeHashFromUploaded($file): string
     {
          return hash_file($this->algo, $file->getRealPath());
     }

     public function checkHash(string $path, string $hash): bool
     {
          return $this->makeHash($path) === $hash;
     }
}
