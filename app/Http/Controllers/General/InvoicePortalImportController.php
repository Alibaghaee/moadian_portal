<?php

namespace App\Http\Controllers\General;

use App\Filters\InvoicePortalImportFilters;
use App\Http\Controllers\Controller;
use App\Http\Resources\InvoicePortalImport\InvoicePortalImportCollection;
use App\Traits\Controllers\AdminGuard;
use App\Models\General\InvoicePortalImport;
use Illuminate\Http\Request;

class InvoicePortalImportController extends Controller
{
    use AdminGuard;

    /**
     * Display a listing of the invoice_portal_import.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, InvoicePortalImportFilters $filters)
    {
        if (request()->expectsJson()) {
            return new InvoicePortalImportCollection(InvoicePortalImport::filter($filters)->paginate(get_per_page($request)));
        }

        return view('admin.globals.index');
    }

    /**
     * Show the form for creating a new invoice_portal_import.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.globals.create', [
            'model' => new InvoicePortalImport,
        ]);
    }

    /**
     * Store a newly created invoice_portal_import in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // validate
        $data = $this->validateStore($request);

        // create
        InvoicePortalImport::create($data);

        // return response
        if ($request->wantsJson()) {
            success_flash();
            return response(['redirect' => route('invoice_portal_imports.index')]);
        }

        return redirect()
            ->route('invoice_portal_imports.index')
            ->with('flash', 'با موفقیت ثبت شد.');
    }

    /**
     * Display the specified invoice_portal_import.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(InvoicePortalImport $invoice_portal_import)
    {
        //
    }

    /**
     * Show the form for editing the specified invoice_portal_import.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(InvoicePortalImport $invoice_portal_import)
    {
        return view('admin.globals.edit', [
            'model'     => $invoice_portal_import,
            'edit_form' => true,
        ]);
    }

    /**
     * Update the specified invoice_portal_import in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvoicePortalImport $invoice_portal_import)
    {
        // validate
        $data = $this->validateStore($request);

        // create
        $invoice_portal_import->update($data);

        success_flash();
        return response(['redirect' => route('invoice_portal_imports.index')]);
    }

    /**
     * Remove the specified invoice_portal_import from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvoicePortalImport $invoice_portal_import)
    {
        return response([
            'result' => $invoice_portal_import->delete(),
        ]);
    }

    /**
     * Validate the invoice_portal_import store request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function validateStore(Request $request)
    {
        return $request->validate([
            //
        ]);
    }

    /**
     * Validate the invoice_portal_import update request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function validateUpdate(Request $request, InvoicePortalImport $invoice_portal_import)
    {
        return $request->validate([
            //
        ]);
    }
}
