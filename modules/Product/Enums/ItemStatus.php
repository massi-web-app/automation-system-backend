<?php

namespace Modules\Product\Enums;

enum ItemStatus: string
{
    case PENDING = 'pending';
    case DELIVERED = 'delivered';
    case RETURNED = 'returned';
}
