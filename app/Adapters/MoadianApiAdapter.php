<?php

namespace App\Adapters;

use App\Service\Moadian\MoadianApi;

class MoadianApiAdapter
{
    protected $moadianApi;

    public function __construct(MoadianApi $moadianApi)
    {
        $this->moadianApi = $moadianApi;
    }

    public function getFormattedSendData()
    {
        $data = $this->moadianApi->submitInvoice();

        $formattedData = [
            'invoice_internal_id' => $this->moadianApi->invoice?->id,
            'reference_number' => $data['result'][0]['referenceNumber'],
            'result' => $data['result'][0]['errorCode'] === null ? true : false,
            'uid' => $data['result'][0]['referenceNumber'],
            'error_code' => $data['result'][0]['errorCode'],
        ];

        return $formattedData;
    }


    public function getFormattedResultData($referenceNumber)
    {
        $data = $this->moadianApi->getResultInvoice($referenceNumber);
        $formattedData = [
            'result' => $data['result']['data'][0]['status'],
            'type' => $data['result']['packetType'],
            'data' =>  $data['result']['data'][0],
        ];

        return $formattedData;
    }
}
