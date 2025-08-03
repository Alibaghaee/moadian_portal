<?php

namespace App\Jobs;

use App\Adapters\MoadianApiAdapter;
use App\Models\General\InvoicePortal;
use App\Models\InvoiceBody;
use App\Service\Base\ApiServiceFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Ramsey\Uuid\Uuid;

class SubmitInvoiceSend implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected InvoicePortal $invoice;


    public function __construct(InvoicePortal $invoice)
    {

        $this->invoice = $invoice;


    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {


        if ($this->invoice->header()->exists() && $this->invoice->bodies()->exists()) {


            $moadian = ApiServiceFactory::create('moadian', $this->invoice);

            $moadian = new MoadianApiAdapter($moadian);

            $data = $moadian->getFormattedSendData();


            if ($data['result']) {
                $this->invoice->changeToPreProcessing();
                $log = $this->invoice->invoiceLogs()->create(['reference_number' => $data['reference_number']]);
                GetResultMoadian::dispatch($log)->onQueue('after_send_processing')->delay(now()->addMinutes(2));
            }

        }
    }


}
