<?php

namespace Modules\Product\Actions\ProductCategory;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Validators\Category\DeletionValidator;
use Modules\Product\Repositories\ProductCategoryRepository;

class DestroyAction
{
     public function __construct(
          private DeletionValidator $validator,
          private ProductCategoryRepository $repository,
     ) {}

     public function execute(Model $category): void
     {

          $this->validator->validate($category->load('children'));

          DB::beginTransaction();

          $category->attributes()->detach();
          $this->repository->deleteWithChildren($category);

          DB::commit();
     }
}
