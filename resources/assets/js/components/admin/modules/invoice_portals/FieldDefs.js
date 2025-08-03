export default [
    // {
    //     name: 'id',
    //     title: 'شماره',
    //     sortField: 'id',
    //     titleClass: 'text-center',
    //     dataClass: 'text-center'
    // },
    {
        name: 'serial_number',
        title: 'شماره',
        sortField: 'serial_number',
        titleClass: 'text-center',
        dataClass: 'text-center'
    },   {
        name: 'moadian_user_name',
        title: 'فروشنده',
        sortField: 'moadian_user_name',
        titleClass: 'text-center',
        dataClass: 'text-center'
    }, {
        name: 'customer_name',
        title: 'خریدار',
        sortField: 'customer_name',
        titleClass: 'text-center',
        dataClass: 'text-center'
    }, {
        name: 'total_tsstam',
        title: 'مبلغ',
        sortField: 'total_tsstam',
        titleClass: 'text-center',
        dataClass: 'text-center'
    },
    {
        name: 'indatim_fa',
        title: 'تاریخ صدور',
        sortField: 'indatim_fa',
        titleClass: 'text-center',
        dataClass: 'text-center'
    },  {
        name: 'type_list',
        title: 'موضوع',
        sortField: 'type_list',
        titleClass: 'text-center',
        dataClass: 'text-center text-xs',
        callback: 'dynamicClass'
    }, {
        name: 'status_list',
        title: 'وضعیت',
        sortField: 'status_list',
        titleClass: 'text-center',
        dataClass: 'text-center text-xs',
        callback: 'dynamicClass'
    },
    {
        name: 'created_at_fa',
        title: 'تاریخ ثبت',
        sortField: 'created_at_fa',
        titleClass: 'text-center',
        dataClass: 'text-center'
    },  {
        name: 'parent_id',
        title: 'فاکتور مرجع',
        sortField: 'parent_id',
        titleClass: 'text-center',
        dataClass: 'text-center'
    },  {
        name: 'message',
        title: 'توضیحات',
        sortField: 'message',
        titleClass: 'text-center',
        dataClass: 'text-center text-xs'
    },
    {
        name: '__component:invoice-portal-custom-actions',
        title: 'عملیات',
        titleClass: 'text-center w-1/5',
        dataClass: 'text-center',
    },{
        name: '__component:invoice-portal-sender-actions',
        title: 'ارسال',
        titleClass: 'text-center',
        dataClass: 'text-center',
    }

]
