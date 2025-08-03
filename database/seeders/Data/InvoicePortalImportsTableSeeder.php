<?php

namespace Data;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InvoicePortalImportsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $invoice_portal_imports = [
            [
                // 'created_at' => now(),
                // 'updated_at' => now(),
            ],
        ];

        // DB::table('invoice_portal_imports')->insert($invoice_portal_imports);
    }
}
