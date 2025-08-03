<?php

namespace App\Listeners;

use App\Events\EbtalInvoiceEvent;
use App\Jobs\SubmitInvoiceSend;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class EbtalInvoiceListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(EbtalInvoiceEvent $event): void
    {
        ///clone invoice with custom data for 'ebtal'



        SubmitInvoiceSend::dispatch($invoice)->onQueue('send_submit_invoice');



    }
}
