<?php

namespace App\Service\Moadian;

use App\Capture\Moadian\src\Dto\InvoiceBodyDto;
use App\Capture\Moadian\src\Dto\InvoiceDto;
use App\Capture\Moadian\src\Dto\InvoiceHeaderDto;
use App\Capture\Moadian\src\Dto\InvoicePaymentDto;
use App\Capture\Moadian\src\Moadian;
use App\Models\General\InvoicePortal;
use App\Models\InvoiceBody;
use App\Models\InvoicePayment;
use App\Capture\Moadian\src\Dto\Token;

class MoadianApi implements MoadianGeneric
{
    public InvoicePortal $invoice;
    public $taxId;

    public function __construct(InvoicePortal $invoice)
    {


        $this->invoice = $invoice;

        //uuid get from server

        $this->moadian = new Moadian(
            $invoice->moadianUser?->public_key,
            file_get_contents(storage_path('/app' . $invoice->moadianUser?->private_key)),
            env('MOADIAN_PUBLIC_KEY_UUID', '6a2bcd88-a871-4245-a393-2843eafe6e02'),
            $invoice->moadianUser?->username,
        );

        $this->taxId = $invoice->moadianUser?->tax_id;

        $this->invoiceInternalId = $this->invoice->serial_number;
        $this->invoiceDateTime = $this->invoice->header->Indati2m;

    }


    public function generateTaxId()
    {
        return $this->moadian->generateTaxId($this->invoiceDateTime, $this->invoiceInternalId);
    }

    public function setToken()
    {

        if ($this->invoice->moadianUser?->is_valid_last_token) {

            $token = $this->invoice->moadianUser?->last_token;

            $token = new Token($token->token, $token->expired_at);
        } else {


            $token = $this->moadian->login();

            $this->invoice->moadianUser->tokens()->create([
                'token' => $token->getToken(),
                'expired_at' => $token->getExpiresAt(),
            ])->save();

        }

        // Login first


// Save the token for your future requests so that you don't have to login for every invoice
// Make sure you use the getExpiresAt to get a new token when your old token expires.
        $this->moadian->setToken($token);
    }

    public function setHeader()
    {
        return (new InvoiceHeaderDto())
            ->setTaxid($this->invoice->header->Taxid)
//                ->setIndati2m(null ) //// now()->getTimestampMs() ///(int)$this->invoice->created_at->timestamp * 1000
            ->setIndatim($this->invoiceDateTime->getTimestampMs())
            ->setInty((int)$this->invoice->header->Inty)
            ->setInno($this->moadian->normalizeInvoiceNumber($this->invoiceInternalId))
            ->setIrtaxid($this->invoice->header->Irtaxid)
            ->setInp((int)$this->invoice->header->Inp)
            ->setIns((int)$this->invoice->header->Ins)
            ->setTins($this->taxId)
            ->setTob((int)$this->invoice->header->Tob)
            ->setBid($this->invoice->header->Bid)
            ->setTinb($this->invoice->header->Tinb)
            ->setSbc($this->invoice->header->Sbc)
            ->setBpc($this->invoice->header->Bpc)
            ->setBbc($this->invoice->header->Bbc)
            ->setFt($this->invoice->header->Ft)
            ->setBpn($this->invoice->header->Bpn)
            ->setScln($this->invoice->header->Scln)
            ->setScc($this->invoice->header->Scc)
            ->setCrn($this->invoice->header->Crn)
            ->setBillid($this->invoice->header->Billid)
            ->setTprdis($this->invoice->total_res_fee)
            ->setTdis($this->invoice->total_dis)
            ->setTadis($this->invoice->total_adis)
            ->setTvam($this->invoice->total_vam)
            ->setTodam($this->invoice->header->Todam ?? 0)
            ->setTbill($this->invoice->total_tsstam)
            ->setSetm($this->invoice->header->Setm)
            ->setCap($this->invoice->header->Cap)
            ->setInsp($this->invoice->header->Insp)
            ->setTvop($this->invoice->header->Tvop)
            ->setTax17($this->invoice->header->Tax17 ?? 0);
    }

    public function setBody()
    {
        $invoiceBodyDtos = collect([]);
        $this->invoice->bodies->each(function (InvoiceBody $body) use ($invoiceBodyDtos) {

            $invoiceBodyDtos->push((new InvoiceBodyDto())
                ->setSstid($body->Sstid)
                ->setSstt($body->Sstt)
                ->setAm($body->Am)
                ->setMu($body->Mu)
                ->setFee($body->Fee)
                ->setCfee($body->Cfee)
                ->setCut($body->Cut)
                ->setExr($body->Exr)
                ->setPrdis($body->Prdis)
                ->setDis($body->Dis)
                ->setAdis($body->Adis)
                ->setVra($body->Vra)
                ->setVam($body->Vam)
                ->setOdt($body->Odt)
                ->setOdr($body->Odr)
                ->setOdam($body->Odam)
                ->setOlt($body->Olt)
                ->setOlr($body->Olr)
                ->setOlam($body->Olam)
                ->setConsfee($body->Consfee)
                ->setSpro($body->Spro)
                ->setBros($body->Bros)
                ->setTcpbs($body->Tcpbs)
                ->setCop($body->Cop)
                ->setVop($body->Vop)
                ->setBsrn($body->Bsrn)
                ->setTsstam($body->Tsstam)
            );
        });

        return $invoiceBodyDtos;

    }

    public function setPayment()
    {
        $invoicePaymentsDtos = collect([]);
        if ($this->invoice->payments()->exists()) {

            $this->invoice->payments->each(function (InvoicePayment $payments) use ($invoicePaymentsDtos) {

                $invoicePaymentsDtos->push((new InvoicePaymentDto())
                    ->setIinn($payments->Iinn)
                    ->setAcn($payments->Acn)
                    ->setTrmn($payments->Trmn)
                    ->setTrn($payments->Trn)
                    ->setPcn($payments->Pcn)
                    ->setPid($payments->Pid)
                    ->setPdt($payments->Pdt->getTimestampMs())
                );
            });
        } else {
            $invoicePaymentsDtos->push((new InvoicePaymentDto())
                ->setIinn(null)
                ->setAcn(null)
                ->setTrmn(null)
                ->setTrn(null)
                ->setPcn(null)
                ->setPid(null)
                ->setPdt(null));
        }

        return $invoicePaymentsDtos;
    }

    public function submitInvoice()
    {
        $invoice2Dto = new InvoiceDto();
        $invoice2Dto->setHeader($this->setHeader());
        $invoice2Dto->setBody($this->setBody()->toArray());
        $invoice2Dto->setPayments($this->setPayment()->toArray());
        $this->setToken();
// Send the invoices
        $response = $this->moadian->sendInvoices([$invoice2Dto]);

        return $response;
    }


    public function getResultInvoice($referenceNumber)
    {
        $this->setToken();
        $response = $this->moadian->inquireByReferenceNumbers([$referenceNumber]);

        return $response;
    }
}
