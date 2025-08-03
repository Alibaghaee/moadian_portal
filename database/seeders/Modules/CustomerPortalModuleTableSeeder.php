<?php

namespace Modules;

use App\Models\General\Module;
use App\Traits\Seeds\DataFill;
use Illuminate\Database\Seeder;

class CustomerPortalModuleTableSeeder extends Seeder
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
        $module_name     = 'customer_portals';
        $controller_name = 'customer_portals';
        $module_icon     = '';

        $module['module'] = [
            'title' => 'مشتریان',
            'name'  => $module_name,
            'icon'  => $module_icon,
        ];

        $module['controllers'] = [
            [
                'controller' => [
                    'name'    => $controller_name,
                    'title'   => 'مشتریان',
                    'icon'    => '',
                    'visible' => false,
                ],
                'actions'    => [
                    [
                        'name'    => 'index',
                        'title'   => 'لیست مشتریان',
                        'visible' => true,
                    ],
                    [
                        'name'    => 'create',
                        'title'   => 'ایجاد مشتریان',
                        'visible' => true,
                    ],
                    [
                        'name'  => 'show',
                        'title' => 'نمایش مشتریان',
                    ],
                    [
                        'name'  => 'edit',
                        'title' => 'ویرایش مشتریان',
                    ],
                    [
                        'name'  => 'destroy',
                        'title' => 'پاک کردن مشتریان',
                    ],
                ],
            ],
        ];

        $module = $this->dataFill($module);

        Module::createModule($module);
    }
}
