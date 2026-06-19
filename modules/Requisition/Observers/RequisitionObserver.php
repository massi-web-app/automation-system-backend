<?php

namespace Modules\Requisition\Observers;

use Illuminate\Support\Str;
use Modules\Requisition\Models\Requisition;


class RequisitionObserver
{


    public function creating(Requisition $requisition): void
    {
        $requisition->request_number = 'REQ-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4));
    }


    /**
     * Handle the Requisition "created" event.
     */
    public function created(Requisition $requisition): void
    {
        //
    }

    /**
     * Handle the Requisition "updated" event.
     */
    public function updated(Requisition $requisition): void
    {
        //
    }

    /**
     * Handle the Requisition "deleted" event.
     */
    public function deleted(Requisition $requisition): void
    {
        //
    }

    /**
     * Handle the Requisition "restored" event.
     */
    public function restored(Requisition $requisition): void
    {
        //
    }

    /**
     * Handle the Requisition "force deleted" event.
     */
    public function forceDeleted(Requisition $requisition): void
    {
        //
    }
}
