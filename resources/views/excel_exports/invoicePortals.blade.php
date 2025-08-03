<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>شماره</strong></th>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>فروشنده </strong></th>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>خریدار </strong></th>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>مبلغ </strong></th>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>تاریخ صدور </strong></th>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>موضوع </strong></th>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>وضعیت </strong></th>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>تاریخ ثبت </strong></th>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>فاکتور مرجع </strong></th>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>شماره منحصر به فرد مالیاتی </strong></th>
        <th style="text-align: center; background-color: #dae1e7; width: 120px; height: 30px; vertical-align: center;">
            <strong>توضیحات </strong></th>

    </tr>
    </thead>
    <tbody>
    @foreach($invoicePortals as $invoice)
        <tr>
            <td style="height: 30px; vertical-align: center; text-align: center;">
                {{ $invoice->serial_number }}
            </td>
            <td style="height: 30px; vertical-align: center; text-align: center;">
                {{ $invoice->moadian_user_name }}
            </td>
            <td style="height: 30px; vertical-align: center; text-align: center;">
                {{ $invoice->customer_name }}
            </td>
            <td style="height: 30px; vertical-align: center; text-align: center;">
                {{ $invoice->total_tsstam }}
            </td>
            <td style="height: 30px; vertical-align: center; text-align: center;">
                {{ $invoice->indatim_fa }}
            </td>
            <td style="height: 30px; vertical-align: center; text-align: center;">
                {{ $invoice->type_fa }}
            </td>

            <td style="height: 30px; vertical-align: center; text-align: center;">
                {{ $invoice->status_fa }}
            </td>

            <td style="height: 30px; vertical-align: center; text-align: center;">
                {{ $invoice->created_at_fa }}
            </td>

            <td style="height: 30px; vertical-align: center; text-align: center;">
                {{ $invoice->parent_id }}
            </td>
            <td style="height: 30px; vertical-align: center; text-align: center;">
                @if($invoice->is_sent)
                    {{ $invoice->tax_id }}
                @endif
            </td>

            <td style="height: 30px; vertical-align: center; text-align: center;">
                {{ $invoice->message }}
            </td>


        </tr>
    @endforeach

    {{-- Summery Section --}}
    <tr>
        <td style="height: 40px;"></td>
    </tr>

    <tr>
        <td style="background-color: #dae1e7; height: 40px; vertical-align: center; text-align: center;">
            <strong>تعداد </strong>
        </td>
        <td style="background-color: #dae1e7; height: 40px; vertical-align: center; text-align: center;">
            <strong>{{ $invoicePortals->count() }}</strong>
        </td>
    </tr>


    {{-- Filter Section --}}
    <tr>
        <td style="height: 40px;"></td>
    </tr>

    @if(count(array_filter(request()->all())))
        <tr>
            <td colspan="2"
                style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">فیلترهای
                اعمال شده
            </td>
        </tr>
    @endif

    @foreach(array_filter(request()->all()) as $key => $item)
        @if($key == 'serial_number')
            <tr>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">شماره فاکتور</td>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">{{ $item }}</td>
            </tr>
        @endif

        @if($key == 'customer_name')
            <tr>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">نام خریدار</td>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">{{ $item }}</td>
            </tr>
        @endif

        @if($key == 'customer_name')
            <tr>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">نام فروشنده</td>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">{{ $item }}</td>
            </tr>
        @endif

        @if($key == 'indatim')
            <tr>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">تاریخ صدور</td>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">{{ $item }}</td>
            </tr>
        @endif
        @if($key == 'created_at')
            <tr>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">تاریخ ثبت</td>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">{{ $item }}</td>
            </tr>
        @endif

        @if($key == 'type')
            <tr>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">نوع</td>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">{{ json_decode($item)->name }}</td>
            </tr>
        @endif

        @if($key == 'status')
            <tr>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">وضعیت</td>
                <td style="background-color: #f2d024; height: 40px; vertical-align: center; text-align: center;">{{ json_decode($item)->name }}</td>
            </tr>
        @endif

    @endforeach


    </tbody>
</table>
