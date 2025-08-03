<?php


use App\Models\General\Province;


/*

|--------------------------------------------------------------------------

| API Routes

|--------------------------------------------------------------------------

|

| Here is where you can register API routes for your application. These

| routes are loaded by the RouteServiceProvider within a group which

| is assigned the "api" middleware group. Enjoy building your API!

|

 */


use App\Models\General\City;

use App\Models\User;

use Illuminate\Support\Arr;


// Route::get('insert_data', function () {

//     \Log::info(time());


//     $data = config('id_pay_data.data');

//     $data = collect($data)->reverse();


//     dd($data);

//     foreach ($data as $key => $value) {

//         echo trim(Arr::get($value, 'national_code'));

//         echo "<br>";


//         $city = City::where('name', Arr::get($value, 'city_id'))->first();


//         $user_record = [

//             'name'             => trim(Arr::get($value, 'name')),

//             'family'           => trim(Arr::get($value, 'family')),

//             'mobile'           => trim(Arr::get($value, 'mobile')),

//             'phone'            => trim(Arr::get($value, 'phone')),

//             'emergency_mobile' => trim(Arr::get($value, 'emergency_mobile')),

//             'national_code'    => trim(Arr::get($value, 'national_code')),

//             'gender'           => trim(Arr::get($value, 'gender')),

//             'field'            => trim(Arr::get($value, 'field')),

//             'province_id'      => trim(Arr::get($value, 'province_id')),

//             'city_id'          => optional($city)->id,

//             'avatar'           => 'ID Pay',

//             'created_at'       => trim(Arr::get($value, 'date')),

//             'updated_at'       => trim(Arr::get($value, 'date')),

//         ];


//         $payment_record = [

//             'title'          => 'پیش پرداخت (ID Pay)',

//             'price'          => '2500000',

//             'payed'          => true,

//             'tracking_code'  => trim(Arr::get($value, 'tracking_code')),

//             'card_number'    => trim(Arr::get($value, 'card_number')),

//             'transaction_id' => 'ID Pay',

//             'refrence_id'    => 'ID Pay',

//             'created_at'     => trim(Arr::get($value, 'date')),

//             'updated_at'     => trim(Arr::get($value, 'date')),

//         ];


//         $user = User::create($user_record);

//         $user->payments()->create($payment_record);

//     }


//     dd('end!');

// });


Route::any('provinces', 'Api\ProvinceController@getProvinces');

Route::any('provinces/{province}/cities', 'Api\ProvinceController@getCities');


// Route::get('/users', function (Request $request) {

//     $request->validate([

//         'name'  => 'integer',

//         'email' => 'email',

//     ]);

//     $perPage = request()->has('per_page') ? (int) request()->per_page : null;

//     $result  = new UserCollection(User::paginate($perPage));


//     return $result;

// });


// Route::get('/levels', function (Request $request) {

//     $perPage = request()->has('per_page') ? (int) request()->per_page : null;

//     $result  = new LevelCollection(Level::paginate($perPage));


//     return $result;

// });


// insert refunds

// Route::get('import/refunds', function () {


//     $refunds = collect(config('refunds_data'))->collapse();

//     foreach ($refunds as $refund) {

//         $user = \App\Models\User::where('national_code', $refund[2])->first();

//         if (!$user) {

//             \Log::info('national code not exists: ' . $refund[2]);

//             continue;

//         }

//         $user->refunds()->create([

//             'iban'  => $refund[6],

//             'price' => $refund[5],

//             'data'  => [

//                 'fullname'      => $refund[9],

//                 'tracking_code' => $refund[10],

//                 'date'          => $refund[11],

//                 'time'          => $refund[12],

//             ],

//         ]);

//     }

//     dd('end ;)');


//     $national_codes = $refunds->pluck(2);

//     return $national_codes;

//     $users = \App\Models\User::whereIn('national_code', $national_codes)->pluck('national_code');

//     return $users;

// });


Route::get('/down', function () {
    \Artisan::call('down');
});

Route::get('/up', function () {
    \Artisan::call('up');
});

Route::get('/clear', function () {
    \Artisan::call('cache:clear');
    \Artisan::call('config:clear');
    \Artisan::call('route:clear');
});


