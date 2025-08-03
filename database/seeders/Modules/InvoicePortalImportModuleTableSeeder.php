<?php

namespace Modules;

use App\Models\General\Module;
use App\Traits\Seeds\DataFill;
use Illuminate\Database\Seeder;

class InvoicePortalImportModuleTableSeeder extends Seeder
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
        $module_name     = 'invoice_portal_imports';
        $controller_name = 'invoice_portal_imports';
        $module_icon     = '';

        $module['module'] = [
            'title' => 'آپلود فاکتور',
            'name'  => $module_name,
            'icon'  => $module_icon,
        ];

        $module['controllers'] = [
            [
                'controller' => [
                    'name'    => $controller_name,
                    'title'   => 'آپلود فاکتور',
                    'icon'    => '',
                    'visible' => false,
                ],
                'actions'    => [
                    [
                        'name'    => 'index',
                        'title'   => 'لیست آپلود فاکتور',
                        'visible' => true,
                    ],
                    [
                        'name'    => 'create',
                        'title'   => 'ایجاد آپلود فاکتور',
                        'visible' => true,
                    ],
                    [
                        'name'  => 'show',
                        'title' => 'نمایش آپلود فاکتور',
                    ],
                    [
                        'name'  => 'edit',
                        'title' => 'ویرایش آپلود فاکتور',
                    ],
                    [
                        'name'  => 'destroy',
                        'title' => 'پاک کردن آپلود فاکتور',
                    ],
                ],
            ],
        ];

        $module = $this->dataFill($module);

        Module::createModule($module);
    }
}
