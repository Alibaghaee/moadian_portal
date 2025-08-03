<?php


use Data\InvoicePortalsTableSeeder;
use Data\InvoiceBodyPortalsTableSeeder;
use Data\CustomerPortalsTableSeeder;
use Data\ProductPortalsTableSeeder;
use Data\MoadianUsersTableSeeder;
use Data\InvoicePortalImportsTableSeeder;
// {{dont_delete_this_comment_one}}
use Illuminate\Database\Seeder;

use Modules\InvoicePortalModuleTableSeeder;
use Modules\CustomerPortalModuleTableSeeder;
use Modules\ProductPortalModuleTableSeeder;
use Modules\MoadianUserModuleTableSeeder;
use Modules\InvoicePortalImportModuleTableSeeder;
// {{dont_delete_this_comment_two}}

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // modules

//        $this->call(InvoicePortalModuleTableSeeder::class);
//        $this->call(CustomerPortalModuleTableSeeder::class);
//        $this->call(ProductPortalModuleTableSeeder::class);
//        $this->call(MoadianUserModuleTableSeeder::class);
        $this->call(InvoicePortalImportModuleTableSeeder::class);
        // {{dont_delete_this_comment_three}}

        // data

//        $this->call(InvoicePortalsTableSeeder::class);
//        $this->call(InvoiceBodyPortalsTableSeeder::class);
//        $this->call(CustomerPortalsTableSeeder::class);
//        $this->call(ProductPortalsTableSeeder::class);
//        $this->call(MoadianUsersTableSeeder::class);
        $this->call(InvoicePortalImportsTableSeeder::class);
        // {{dont_delete_this_comment_four}}
    }
}
