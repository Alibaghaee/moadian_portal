<?php

namespace App\Listeners;


use App\Events\SubmitInvoiceEvent;


use App\Jobs\SubmitInvoiceSend;


class SubmitInvoiceListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {


    }

    /**
     * Handle the event.
     */
    public function handle(SubmitInvoiceEvent $event): void
    {

        SubmitInvoiceSend::dispatch($event->invoice)->onQueue('send_submit_invoice');
    }

}
