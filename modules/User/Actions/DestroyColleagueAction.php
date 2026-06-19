<?php

namespace Modules\User\Actions;

use Illuminate\Support\Facades\DB;
use Modules\User\Models\Colleague;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Validators\Colleague\DeletionValidator;

class DestroyColleagueAction
{
     public function __construct(
          private DeletionValidator $validator,
     ) {}

     public function execute(Colleague $colleague): void
     {

          $this->validator->validate($colleague);

          DB::beginTransaction();

          $colleague->receipts()->delete();
          $colleague->delete();

          DB::commit();
     }
}
