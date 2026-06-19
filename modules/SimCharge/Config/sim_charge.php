<?php

use Modules\SimCharge\Models\SimCharge;
use Modules\SimCharge\Models\SimChargeAssignment;

return [
    'model' => [
        'sim_charge' => SimCharge::class,
        'sim_charge_assignment' => SimChargeAssignment::class,
    ],
];
