<?php

namespace App\Http\Controllers\General;

use App\Filters\CustomerPortalFilters;
use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerPortal\CustomerPortalCollection;
use App\Traits\Controllers\AdminGuard;
use App\Models\General\CustomerPortal;
use Illuminate\Http\Request;

class CustomerPortalController extends Controller
{
    use AdminGuard;

    /**
     * Display a listing of the customer_portal.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, CustomerPortalFilters $filters)
    {
        if (request()->expectsJson()) {
            return new CustomerPortalCollection(CustomerPortal::filter($filters)->paginate(get_per_page($request)));
        }

        return view('admin.globals.index');
    }

    /**
     * Show the form for creating a new customer_portal.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.globals.create', [
            'model' => new CustomerPortal,
            'tobList' => CustomerPortal::$tobList,
        ]);
    }

    /**
     * Store a newly created customer_portal in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // validate
        $data = $this->validateStore($request);

        // create
        CustomerPortal::create(multiselect_adapter($data));

        // return response
        if ($request->wantsJson()) {
            success_flash();
            return response(['redirect' => route('customer_portals.index')]);
        }

        return redirect()
            ->route('customer_portals.index')
            ->with('flash', 'با موفقیت ثبت شد.');
    }

    /**
     * Display the specified customer_portal.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(CustomerPortal $customer_portal)
    {
        //
    }

    /**
     * Show the form for editing the specified customer_portal.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(CustomerPortal $customer_portal)
    {
        return view('admin.globals.edit', [
            'model'     => $customer_portal,
            'edit_form' => true,
            'tobList' => CustomerPortal::$tobList,

        ]);
    }

    /**
     * Update the specified customer_portal in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CustomerPortal $customer_portal)
    {
        // validate
        $data = $this->validateStore($request);

        // create
        $customer_portal->update(multiselect_adapter($data));

        success_flash();
        return response(['redirect' => route('customer_portals.index')]);
    }

    /**
     * Remove the specified customer_portal from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(CustomerPortal $customer_portal)
    {
        return response([
            'result' => $customer_portal->delete(),
        ]);
    }

    /**
     * Validate the customer_portal store request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function validateStore(Request $request)
    {
        return $request->validate([
            'name'         => 'required',
            'Tob.id'         => 'nullable',
            'Bid'         => 'nullable',
            'Tinb'         => 'nullable',
            'Bpc'         => 'nullable',
        ]);
    }

    /**
     * Validate the customer_portal update request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function validateUpdate(Request $request, CustomerPortal $customer_portal)
    {
        return $request->validate([
            //
        ]);
    }
}
