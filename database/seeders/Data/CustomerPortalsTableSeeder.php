<?php

namespace Data;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerPortalsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $customer_portals = [
            [
                // 'created_at' => now(),
                // 'updated_at' => now(),
            ],
        ];

        // DB::table('customer_portals')->insert($customer_portals);
    }
}
