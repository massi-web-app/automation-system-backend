<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\FormSession;

class FormSessionRepository extends AbstractRepository
{
    public function __construct(FormSession $formSession)
    {
        parent::__construct($formSession);
    }

}
