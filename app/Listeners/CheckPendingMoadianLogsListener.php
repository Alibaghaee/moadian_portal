<?php

namespace App\Listeners;

use App\Events\CheckPendingMoadianLogsEvent;
use App\Jobs\GetResultMoadian;
use App\Models\InvoiceLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CheckPendingMoadianLogsListener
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
    public function handle(CheckPendingMoadianLogsEvent $event): void
    {


        $logs = InvoiceLog::pending()->orderBy('created_at')->get();

        $logs->each(function (InvoiceLog $log) {

            GetResultMoadian::dispatch($log)->onQueue('after_send_processing');
        });


    }
}
