<?php

namespace App\Http\Controllers\General;

use App\Filters\ProductPortalFilters;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductPortal\ProductPortalCollection;
use App\Traits\Controllers\AdminGuard;
use App\Models\General\ProductPortal;
use Illuminate\Http\Request;

class ProductPortalController extends Controller
{
    use AdminGuard;

    /**
     * Display a listing of the product_portal.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, ProductPortalFilters $filters)
    {
        if (request()->expectsJson()) {
            return new ProductPortalCollection(ProductPortal::filter($filters)->paginate(get_per_page($request)));
        }

        return view('admin.globals.index');
    }

    /**
     * Show the form for creating a new product_portal.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.globals.create', [
            'model' => new ProductPortal,
            'muList' =>  ProductPortal::$muList,
        ]);
    }

    /**
     * Store a newly created product_portal in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // validate
        $data = $this->validateStore($request);

        // create
        ProductPortal::create(multiselect_adapter($data));

        // return response
        if ($request->wantsJson()) {
            success_flash();
            return response(['redirect' => route('product_portals.index')]);
        }

        return redirect()
            ->route('product_portals.index')
            ->with('flash', 'با موفقیت ثبت شد.');
    }

    /**
     * Display the specified product_portal.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(ProductPortal $product_portal)
    {
        //
    }

    /**
     * Show the form for editing the specified product_portal.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(ProductPortal $product_portal)
    {
        return view('admin.globals.edit', [
            'model'     => $product_portal,
            'edit_form' => true,
            'muList' =>  ProductPortal::$muList,

        ]);
    }

    /**
     * Update the specified product_portal in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProductPortal $product_portal)
    {
        // validate
        $data = $this->validateStore($request);

        // create
        $product_portal->update(multiselect_adapter($data));

        success_flash();
        return response(['redirect' => route('product_portals.index')]);
    }

    /**
     * Remove the specified product_portal from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductPortal $product_portal)
    {
        return response([
            'result' => $product_portal->delete(),
        ]);
    }

    /**
     * Validate the product_portal store request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function validateStore(Request $request)
    {
        return $request->validate([
            'Sstt'         => 'required',
            'Sstid'         => 'required',
            'Mu.id'         => 'required',
        ]);
    }

    /**
     * Validate the product_portal update request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function validateUpdate(Request $request, ProductPortal $product_portal)
    {
        return $request->validate([
            //
        ]);
    }
}
