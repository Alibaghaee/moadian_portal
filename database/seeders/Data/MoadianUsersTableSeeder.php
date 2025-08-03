<?php

namespace Data;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MoadianUsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $moadian_users = [
            [
                // 'created_at' => now(),
                // 'updated_at' => now(),
            ],
        ];

        // DB::table('moadian_users')->insert($moadian_users);
    }
}
