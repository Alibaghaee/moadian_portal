<?php

namespace App\Http\Controllers\General;

use App\Capture\Moadian\src\Moadian;
use App\Filters\MoadianUserFilters;
use App\Http\Controllers\Controller;
use App\Http\Resources\MoadianUser\MoadianUserCollection;
use App\Traits\Controllers\AdminGuard;
use App\Models\General\MoadianUser;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MoadianUserController extends Controller
{
    use AdminGuard;

    /**
     * Display a listing of the moadian_user.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, MoadianUserFilters $filters)
    {
        if (request()->expectsJson()) {
            return new MoadianUserCollection(MoadianUser::filter($filters)->paginate(get_per_page($request)));
        }

        return view('admin.globals.index');
    }

    /**
     * Show the form for creating a new moadian_user.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.globals.create', [
            'model' => new MoadianUser,
            'statusList' => MoadianUser::$statusList,
        ]);
    }

    /**
     * Store a newly created moadian_user in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // upload files
        if (is_upload_request($request)) {
            return $this->uploadFiles($request);
        }
        // validate
        $data = $this->validateStore($request);

        // create
        MoadianUser::create(multiselect_adapter($data));

        // return response
        if ($request->wantsJson()) {
            success_flash();
            return response(['redirect' => route('moadian_users.index')]);
        }

        return redirect()
            ->route('moadian_users.index')
            ->with('flash', 'با موفقیت ثبت شد.');
    }

    /**
     * Display the specified moadian_user.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show(MoadianUser $moadian_user)
    {
        //
    }

    /**
     * Show the form for editing the specified moadian_user.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(MoadianUser $moadian_user)
    {
        return view('admin.globals.edit', [
            'model' => $moadian_user,
            'edit_form' => true,
            'statusList' => MoadianUser::$statusList,
        ]);
    }

    /**
     * Update the specified moadian_user in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MoadianUser $moadian_user)
    {
        // validate
        $data = $this->validateStore($request);

        // create
        $moadian_user->update(multiselect_adapter($data));

        success_flash();
        return response(['redirect' => route('moadian_users.index')]);
    }

    /**
     * Remove the specified moadian_user from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(MoadianUser $moadian_user)
    {
        return response([
            'result' => $moadian_user->delete(),
        ]);
    }


    public function test(MoadianUser $moadian_user)
    {
        try {
            $moadian = new Moadian(
                $moadian_user->public_key,
                file_get_contents(storage_path('/app'.$moadian_user->private_key)),
                env('MOADIAN_PUBLIC_KEY_UUID','6a2bcd88-a871-4245-a393-2843eafe6e02'),
                $moadian_user->username,
            );
            $token = $moadian->login();


            $timestamp=$token->getExpiresAt();

            if(is_int($timestamp)){

                flash_message('با موفقیت متصل شد');
                return redirect()->route('moadian_users.index');
            }else{

                flash_message('خطا در اتصال!!!','error');

                return redirect()->route('moadian_users.index');
            }
        }catch (\Exception $e){

            flash_message('خطا در اتصال!!!','error');

            return redirect()->route('moadian_users.index');
        }





    }


    /**
     * Validate the moadian_user store request.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    protected function validateStore(Request $request)
    {
        return $request->validate([
            'name' => 'required',
            'username' => 'required',
            'tax_id' => 'required',
            'status.id' => 'required',
            'public_key' => 'required',
            'private_key' => 'required',
        ]);
    }

    /**
     * Validate the moadian_user update request.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    protected function validateUpdate(Request $request, MoadianUser $moadian_user)
    {
        return $request->validate([
            //
        ]);
    }

    protected function validateFile(Request $request)
    {
        $request->validate([

            'private_key' => 'file',
        ]);
    }

    protected function uploadFiles($request)
    {
        $this->validateFile($request);

        if ($request->has('private_key')) {

            $uniqueFileName = Str::uuid() . '.' . $request->file('private_key')->getClientOriginalExtension();


            return [['path' => '/' . $request->file('private_key')->storeAs('secrets', $uniqueFileName, 'local')]];
        }

    }
}
