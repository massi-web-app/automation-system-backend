<?php

namespace Modules\Product\Enums;

enum ReceiptStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case Signed = 'signed';
    case Reject = 'reject';
    case Cancelled = 'cancelled';
}
