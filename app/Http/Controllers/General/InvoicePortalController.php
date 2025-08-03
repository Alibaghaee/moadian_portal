<?php

namespace App\Http\Controllers\General;

use App\Events\EbtalInvoiceEvent;
use App\Events\SubmitInvoiceEvent;
use App\Exports\InvoicePortalsExport;
use App\Exports\TravelsExport;
use App\Filters\InvoicePortalFilters;
use App\Http\Controllers\Controller;
use App\Http\Resources\InvoicePortal\InvoicePortalCollection;
use App\Models\General\CustomerPortal;
use App\Models\General\MoadianUser;
use App\Models\General\ProductPortal;
use App\Models\InvoiceBody;
use App\Models\InvoiceHeader;
use App\Models\InvoicePayment;
use App\Traits\Controllers\AdminGuard;
use App\Models\General\InvoicePortal;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class InvoicePortalController extends Controller
{
    use AdminGuard;

    /**
     * Display a listing of the invoice_portal.
     *
     */
    public function index(Request $request, InvoicePortalFilters $filters)
    {
        if (request()->expectsJson()) {
            return new InvoicePortalCollection(InvoicePortal::published()->with('header', 'bodies', 'invoiceLogs', 'moadianUser')->filter($filters)->paginate(get_per_page($request)));
        }
        $data['options']['statusList'] = InvoicePortal::$statusList;
        $data['options']['typeList'] = InvoicePortal::$typeList;

        return view('admin.globals.index', compact('data'));
    }


    public function showInvoiceHeader(InvoicePortal $invoice)
    {
        if (request()->expectsJson()) {

            return response($invoice->header->load('invoicePortal.moadianUser'));
        }
    }

    public function showInvoiceBody(InvoiceBody $invoiceBody)
    {
        if (request()->expectsJson()) {

            return response($invoiceBody->load('productPortal'));
        }
    }

    public function showInvoicePayments(InvoicePortal $invoice)
    {
        if (request()->expectsJson()) {

            return response($invoice->payments);
        }
    }

    public function showInvoiceBodies(InvoicePortal $invoice)
    {
        if (request()->expectsJson()) {

            return response($invoice->bodies);
        }
    }

    public function submitInvoice(InvoicePortal $invoice)
    {
        if (request()->expectsJson()) {

            if ($invoice->status_has_pending_for_complete) {

                $invoice->generateTaxId();
                $invoice->manualErjaeiCreated();
                $invoice->changeToStack();
                return response([
                    'result' => true,
                ]);

            }
        }
    }

    public function sendInvoice(InvoicePortal $invoice)
    {
        if (request()->expectsJson()) {

            $invoice->changeToPending();


            event(new SubmitInvoiceEvent($invoice->load(['header', 'bodies', 'payments'])));
            return response([
                'result' => true,
            ]);
        }
    }

    public function ebtalInvoice(Request $request, InvoicePortal $invoice)
    {
        $result = false;
        $request->validate([
            'Indatim' => 'required',
            'serial_number' => [
                'required',
                'integer',
                'not_in:0',
                Rule::unique('invoice_portals')->where(function ($query) use ($request, $invoice) {
                    return $query->where('moadian_user_id', $invoice->moadian_user_id);
                })
            ],
        ]);
        $data['Indatim'] = $request->Indatim;
        $data['serial_number'] = $request->serial_number;
        if (request()->expectsJson() && ($invoice->type !== 'ebtal')) {

            $invoice = $invoice->cloneInvoiceForEbtal($data);

            $invoice->changeToStack();
            $invoice->generateTaxId();


            $result = true;
        }

        return response(['result' => $result]);
    }

    public function deleteBody(InvoiceBody $invoiceBody)
    {
        if (request()->expectsJson()) {

            return response(['result' => $invoiceBody->delete()], 204);
        }
    }

    public function deletePayment(InvoicePayment $invoicePayment)
    {
        if (request()->expectsJson()) {

            return response(['result' => $invoicePayment->delete()], 204);
        }
    }

    /**
     * Show the form for creating a new invoice_portal.
     *
     */
    public function create()
    {
        return view('admin.modules.invoice_portals.form_create', [
            'model' => new InvoicePortal,
            'moadianuserlist' => MoadianUser::asOptions()->get(),
            'intyList' => InvoicePortal::$intyList,
            'ftlist' => InvoicePortal::$ftlist,
            'tobList' => InvoicePortal::$tobList,
            'patternList' => InvoicePortal::$patternList,
            'subjectList' => InvoicePortal::$subjectList,
            'customerList' => CustomerPortal::asOption()->get(),
            'settlementMethodList' => InvoicePortal::$settlementMethodList,
            'muList' => InvoicePortal::$muList,
            'productPortalList' => ProductPortal::asOption()->get(),
            'vralist' => InvoicePortal::$vralist,
        ]);
    }

    public function eslahShowInvoice(InvoicePortal $invoice)
    {

        $invoice = $invoice->firstOrCloneInvoiceForEslah();

        return view('admin.modules.invoice_portals.form_eslah', [
            'model' => new InvoicePortal,
            'invoice' => $invoice->load('header', 'bodies', 'payments', 'moadianUser', 'parentEslah.header'),
            'moadianuserlist' => MoadianUser::asOptions()->get(),
            'intyList' => InvoicePortal::$intyList,
            'tobList' => InvoicePortal::$tobList,
            'patternList' => InvoicePortal::$patternList,
            'subjectList' => InvoicePortal::$subjectList,
            'customerList' => CustomerPortal::asOption()->get(),
            'settlementMethodList' => InvoicePortal::$settlementMethodList,
            'muList' => InvoicePortal::$muList,
            'productPortalList' => ProductPortal::asOption()->get(),
            'vralist' => InvoicePortal::$vralist,
        ]);
    }

    public function salesReturnShowInvoice(InvoicePortal $invoice)
    {

        $invoice = $invoice->firstOrCloneInvoiceForSalesReturn();

        return view('admin.modules.invoice_portals.form_sales_return', [
            'model' => new InvoicePortal,
            'invoice' => $invoice->load('header', 'bodies', 'payments', 'moadianUser', 'parentSalesReturn.header'),
            'moadianuserlist' => MoadianUser::asOptions()->get(),
            'intyList' => InvoicePortal::$intyList,
            'ftlist' => InvoicePortal::$ftlist,
            'tobList' => InvoicePortal::$tobList,
            'patternList' => InvoicePortal::$patternList,
            'subjectList' => InvoicePortal::$subjectList,
            'customerList' => CustomerPortal::asOption()->get(),
            'settlementMethodList' => InvoicePortal::$settlementMethodList,
            'muList' => InvoicePortal::$muList,
            'productPortalList' => ProductPortal::asOption()->get(),
            'vralist' => InvoicePortal::$vralist,
        ]);
    }

    /**
     * Store a newly created invoice_portal in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        if ($request->invoice_header) {
            $data = $this->validateInvoiceHeader($request);

            $data = multiselect_adapter($data);

            $customer = CustomerPortal::findOrFail($data['customer_id']);
            $subject = InvoicePortal::findSubjectFromId((int)$data['subject']);
            $invoicePortal = InvoicePortal::create([
                'serial_number' => $data['serial_number'],
                'moadian_user_id' => $data['moadian_user_id'],
                'customer_id' => $data['customer_id'],
                'status' => 'pending_for_' . $subject,
                'type' => $subject,
            ]);
            $headerStructure = [
                'invoice_portal_id' => $invoicePortal->id,
                'Irtaxid' => $data['Irtaxid'],
                'Indatim' => $data['indatim'],
                'Indati2m' => $data['indatim'],
                'Inty' => $data['inty'],
                'Inp' => $data['pattern'],
                'Ins' => $data['subject'],
                'Cap' => $data['Cap'],
                'Insp' => $data['Insp'],
                'Tax17' => $data['Tax17'],
                'Sbc' => $data['Sbc'],
                'Bbc' => $data['Bbc'],


                'Tob' => $customer->Tob,
                'Bid' => $customer->Bid,
                'Tinb' => $customer->Tinb,
                'Setm' => $data['settlementmethod'],
                'name' => $customer->name,
                'Bpc' => $customer->Bpc,
            ];
            if ($headerStructure['Inp'] === 4) {

                $headerStructure['Crn'] = $data['Crn'];
            }
            $invoiceHeader = InvoiceHeader::create($headerStructure);
            return response($invoiceHeader->load('invoicePortal.moadianUser'));
        }

        if ($request->invoice_body) {

            $data = $this->validateInvoiceBody($request);
            $data = multiselect_adapter($data);
            $product = ProductPortal::findOrFail($data['productportal']);

            $BodyStructure = [
                'invoice_portal_id' => $data['invoice_portal_id'],
                'product_portal_id' => $product->id,
                'Am' => number_format(to_english_numbers($data['Am'] ?? '0'), 3, '.', ''),
                'Fee' => number_format(to_english_numbers($data['Fee'] ?? '0'), 3, '.', ''),
                'Vra' => number_format(to_english_numbers($data['Vra'] ?? '0'), 3, '.', ''),
                'Dis' => number_format(to_english_numbers($data['Dis'] ?? '0'), 3, '.', ''),

                'Sstt' => $product->Sstt,
                'Sstid' => $product->Sstid,
                'Mu' => $product->Mu,
            ];

            if ($data['Inp'] === '4') {

                $BodyStructure['Bsrn'] = $data['Bsrn'];
            }

            $invoiceBody = InvoiceBody::create($BodyStructure);

            return response($invoiceBody);
        }
        if ($request->invoice_payment) {

            $data = $this->validateInvoicePayment($request);
            $data = multiselect_adapter($data);


            $invoicePayment = InvoicePayment::create([
                'invoice_portal_id' => $data['invoice_portal_id'],


                'Iinn' => to_english_numbers($data['Iinn'] ?? '0'),
                'Acn' => to_english_numbers($data['Acn'] ?? '0'),
                'Trmn' => to_english_numbers($data['Trmn'] ?? '0'),
                'Trn' => to_english_numbers($data['Trn'] ?? '0'),
                'Pcn' => to_english_numbers($data['Pcn'] ?? '0'),
                'Pid' => to_english_numbers($data['Pid'] ?? '0'),
                'Pdt' => $data['Pdt'],
            ]);

            return response($invoicePayment);
        }
        if ($request->invoice_completed) {

            $data = $this->validateInvoiceCompleted($request);
            $invoicePortal = InvoicePortal::findOrFail($data['invoice_portal_id']);

            $invoicePortal->update('status', 'completed');
            if ($request->wantsJson()) {
                success_flash();
                return response(['redirect' => route('invoice_portals.index')]);
            }

            return redirect()
                ->route('invoice_portals.index')
                ->with('flash', 'با موفقیت ثبت شد.');

        }
    }

    /**
     * Display the specified invoice_portal.
     *
     * @param int $id
     */
    public function show(InvoicePortal $invoice_portal)
    {
        $invoice_portal->load('header', 'bodies', 'payments', 'moadianUser');

        if (request()->expectsJson()) {

            return response($invoice_portal);
        }

        return view('admin.modules.invoice_portals.show', compact('invoice_portal'));
    }

    public function ebtalShowInvoice(InvoicePortal $invoice)
    {
        $invoice->load('header', 'bodies', 'payments', 'moadianUser');


        if (request()->expectsJson() && $invoice->type === 'main') {

            return response($invoice);
        }

        return view('admin.modules.invoice_portals.ebtal', compact('invoice'));
    }

    /**
     * Show the form for editing the specified invoice_portal.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(InvoicePortal $invoice_portal)
    {
        return view('admin.globals.edit', [
            'model' => $invoice_portal,
            'edit_form' => true,
            'customerList' => CustomerPortal::asOption()->get(),
        ]);
    }

    /**
     * Update the specified invoice_portal in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvoicePortal $invoice_portal)
    {
        // validate
        $data = $this->validateStore($request);

        // create
        $invoice_portal->update($data);

        success_flash();
        return response(['redirect' => route('invoice_portals.index')]);
    }

    /**
     * Remove the specified invoice_portal from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvoicePortal $invoice_portal)
    {

        return response([
            'result' => $invoice_portal->delete(),
        ]);
    }


    public function updateHeader(Request $request, InvoiceHeader $invoiceHeader)
    {
        $data = $request->validate([
            'indatim' => 'required',
            'settlementmethod' => 'required',
            'serial_number' => [
                'required',
                'integer',
                'not_in:0',
                Rule::unique('invoice_portals')->where(function ($query) use ($request, $invoiceHeader) {
                    return $query->where('moadian_user_id', $invoiceHeader->invoicePortal->moadian_user_id);
                })->ignore($invoiceHeader->invoicePortal->id)
            ],
        ]);


        $invoiceHeader->invoicePortal()->update(['serial_number' => $data['serial_number']]);

        $invoiceHeader->update([
            'Indatim' => $data['indatim'],
            'Indati2m' => $data['indatim'],
            'Setm' => $data['settlementmethod'],
        ]);
        return response([
            'result' => $invoiceHeader->load('invoicePortal.moadianUser'),
        ]);
    }

    public function updateInvoiceBody(Request $request, InvoiceBody $invoiceBody)
    {
        $data = $request->validate([
            'Am' => 'required',
            'Fee' => 'required',
            'Vra' => 'required',
            'Dis' => 'nullable',
        ]);

        $invoiceBody->update([
            'Am' => number_format(to_english_numbers($data['Am'] ?? '0'), 3, '.', ''),
            'Fee' => number_format(to_english_numbers($data['Fee'] ?? '0'), 3, '.', ''),
            'Vra' => number_format(to_english_numbers($data['Vra'] ?? '0'), 3, '.', ''),
            'Dis' => number_format(to_english_numbers($data['Dis'] ?? '0'), 3, '.', ''),


        ]);
        return response([
            'result' => $invoiceBody->load('invoicePortal.moadianUser'),
        ]);
    }

    /**
     * Validate the invoice_portal store request.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    protected function validateStore(Request $request)
    {
        return $request->validate([
            'Inty.id' => 'required',
            'pattern.id' => 'required',
            'subject.id' => 'required',
            'customer.id' => 'required',
            'settlement_method.id' => 'required',
        ]);
    }

    protected function validateInvoiceHeader(Request $request)
    {
        $data = [
            'serial_number' => [
                'required',
                'integer',
                'not_in:0',
                Rule::unique('invoice_portals')->where(function ($query) use ($request) {
                    return $query->where('moadian_user_id', $request->moadian_user_id);
                })
            ],
            'moadian_user_id' => 'required|exists:moadian_users,id',
            'indatim' => 'required',
            'inty' => 'required',
            'pattern' => 'required',
            'subject' => 'required',
            'customer_id' => 'required',
            'settlementmethod' => 'required',
            'Cap' => 'nullable',
            'Insp' => 'nullable',
            'Tax17' => 'nullable',
            'Sbc' => 'nullable',
            'Bbc' => 'nullable',
            'Irtaxid' => 'nullable',
        ];

        if ($request->pattern === 4) {

            $data['Crn'] = 'required';

        }
        return $request->validate($data);
    }

    protected function validateInvoiceBody(Request $request)
    {
        $data = [
            'invoice_portal_id' => 'required|exists:invoice_portals,id',
            'productportal' => 'required',
            'Am' => 'required',
            'Fee' => 'required',
            'Vra' => 'required',
            'Dis' => 'nullable',
            'hasDis' => 'nullable',
            'Inp' => 'nullable',
        ];

        if ($request->Inp === '4') {

            $data['Bsrn'] = 'required';

        }
        return $request->validate($data);
    }

    protected function validateInvoicePayment(Request $request)
    {
        return $request->validate([
            'invoice_portal_id' => 'required|exists:invoice_portals,id',
            'Iinn' => 'required',
            'Acn' => 'required',
            'Trmn' => 'required',
            'Trn' => 'required',
            'Pcn' => 'required',
            'Pid' => 'required',
            'Pdt' => 'required',
        ]);
    }

    protected function validateInvoiceCompleted(Request $request)
    {
        return $request->validate([
            'invoice_portal_id' => 'required|exists:invoice_portals,id',
        ]);
    }

    /**
     * Validate the invoice_portal update request.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    protected function validateUpdate(Request $request, InvoicePortal $invoice_portal)
    {
        return $request->validate([
            //
        ]);
    }


    public function export(Request $request, InvoicePortalFilters $filters)
    {

        $invoices = new InvoicePortalCollection(InvoicePortal::published()->with('header', 'bodies', 'invoiceLogs', 'moadianUser')->filter($filters)->get());
        return Excel::download(
            new InvoicePortalsExport($invoices),
            'invoice__' .
            \Carbon\Carbon::now()->toDateTimeString() .
            '.xlsx');
    }


    public function importExcelBody(Request $request, InvoicePortal $invoice_portal)
    {
        if (is_upload_request($request)) {
            return $this->uploadFiles($request);
        }

        $data = $request->validate([
            'excel_file' => 'required',
        ]);
        $invoice_portal->imports()->create(['file' => $data['excel_file']]);

        return response([
            'result' => true,
        ]);
    }


    protected function validateFile(Request $request)
    {
        $request->validate([

            'excel_file' => 'file|mimes:xlsx,xls|max:2048',
        ]);
    }

    protected function uploadFiles($request)
    {
        $this->validateFile($request);

        if ($request->has('excel_file')) {

            $uniqueFileName = Str::uuid() . '.' . $request->file('excel_file')->getClientOriginalExtension();


            return [['path' => '/' . $request->file('excel_file')->storeAs('secrets/xls', $uniqueFileName, 'local')]];
        }

    }
}
