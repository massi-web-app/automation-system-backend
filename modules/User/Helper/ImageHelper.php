<?php

namespace Modules\User\Helper;

use Exception;
use Illuminate\Http\UploadedFile;
use Intervention\Image\Interfaces\ImageInterface;
use Intervention\Image\Laravel\Facades\Image;

class ImageHelper
{
     protected int $width = 200;
     protected int $height = 200;
     protected ?ImageInterface $image = null;

     public function read(UploadedFile $file): static
     {
          $this->image = Image::read($file);
          return $this;
     }

     public function width(int $width): static
     {
          $this->width = $width;
          return $this;
     }

     public function height(int $height): static
     {
          $this->height = $height;
          return $this;
     }

     public function resize($width = null, $height = null)
     {
          $this->checkExistImage();

          $width = $width ?? $this->width;
          $height = $height ?? $this->height;


          $this->image = $this->image->resize($width, $height);
          return $this;
     }

     public function getImage(): string
     {
          $this->checkExistImage();
          return $this->image->encode();
     }

     private function checkExistImage(): void
     {
          throw_if(
               is_null($this->image),
               Exception::class,
               "not set read image"
          );
     }
}
