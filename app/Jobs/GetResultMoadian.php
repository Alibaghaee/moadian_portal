<?php

namespace App\Jobs;

use App\Adapters\MoadianApiAdapter;
use App\Models\General\InvoicePortal;
use App\Models\InvoiceLog;
use App\Service\Base\ApiServiceFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GetResultMoadian implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public InvoiceLog $log;

    /**
     * Create a new job instance.
     */
    public function __construct(InvoiceLog $log)
    {

        $this->log = $log;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->log->invoice?->changeToProcessing();

        $moadian = ApiServiceFactory::create('moadian', $this->log->invoice);

        $moadian = new MoadianApiAdapter($moadian);

        $data = $moadian->getFormattedResultData($this->log->reference_number);


        $this->log->data = $data['data'];
        $this->log->save();
        if ($data['result'] === 'SUCCESS') {

            $this->log->changeToSuccess();
            $this->log->invoice?->changeToSent();
        } elseif ($data['result'] === 'FAILED') {

            $this->log->changeToFailed();
            $this->log->invoice?->changeToFailed();
        } elseif ($data['result'] === 'PENDING') {

            $this->log->changeToPending();
            $this->log->invoice?->changeToPendingProcessing();
        } else {

            $this->log->changeToPending();
            $this->log->invoice?->changeToPendingProcessing();
        }
    }
}
