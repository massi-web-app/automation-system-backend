<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Models\Receipt;

class ShowAllUsersResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user' => $this->first_name . ' ' . $this->last_name,
            'personal_code' => !empty($this->user) ? $this->user->personal_code : 'کاربر همکار فاقد کد پرسنلی',
        ];

    }

}
