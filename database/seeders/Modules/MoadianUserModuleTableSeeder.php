<?php

namespace Modules;

use App\Models\General\Module;
use App\Traits\Seeds\DataFill;
use Illuminate\Database\Seeder;

class MoadianUserModuleTableSeeder extends Seeder
{
    use DataFill;
    /**
     * Run the database seeds.
     *
     * @return void
     */
    private $default_actions_icon;

    public function __construct()
    {
        $this->default_actions_icon = '';
    }

    public function run()
    {
        $module_name     = 'moadian_users';
        $controller_name = 'moadian_users';
        $module_icon     = '';

        $module['module'] = [
            'title' => 'کاربر مودیان',
            'name'  => $module_name,
            'icon'  => $module_icon,
        ];

        $module['controllers'] = [
            [
                'controller' => [
                    'name'    => $controller_name,
                    'title'   => 'کاربر مودیان',
                    'icon'    => '',
                    'visible' => false,
                ],
                'actions'    => [
                    [
                        'name'    => 'index',
                        'title'   => 'لیست کاربر مودیان',
                        'visible' => true,
                    ],
                    [
                        'name'    => 'create',
                        'title'   => 'ایجاد کاربر مودیان',
                        'visible' => true,
                    ],
                    [
                        'name'  => 'show',
                        'title' => 'نمایش کاربر مودیان',
                    ],
                    [
                        'name'  => 'edit',
                        'title' => 'ویرایش کاربر مودیان',
                    ],
                    [
                        'name'  => 'destroy',
                        'title' => 'پاک کردن کاربر مودیان',
                    ],
                ],
            ],
        ];

        $module = $this->dataFill($module);

        Module::createModule($module);
    }
}
