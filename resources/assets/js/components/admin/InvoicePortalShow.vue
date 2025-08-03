<template>
    <div>
        <div class="border rounded p-2 mb-2 w-full " v-if="invoice">
            <div class="bg-blue text-center text-white p-1 m-2">سرآمد صورت حساب</div>
            <div class="flex flex-row ">


                <div class="grid grid-cols-2 p-2 mx-auto">
                    <div class="flex flex-row border ">
                        <div class="border-l px-1">سریال صورتحساب</div>
                        <div class="text-gray px-1">{{ invoice.serial_number }}</div>
                    </div>




                    <div class="flex flex-row border ">
                        <div class="border-l px-1">فروشنده</div>
                        <div class="text-gray px-1">{{ seller }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1"> نوع صورتحساب</div>
                        <div class="text-gray px-1">{{ invoice.header.inty_fa }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1">موضوع صورتحساب</div>
                        <div class="text-gray px-1">{{ invoice.header.ins_fa }}</div>
                    </div>
                    <div class="flex flex-row border ">
                        <div class="border-l px-1">الگو صورتحساب</div>
                        <div class="text-gray px-1">{{ invoice.header.inp_fa }}</div>
                    </div>
                    <div class="flex flex-row border ">
                        <div class="border-l px-1">نام شخص</div>
                        <div class="text-gray px-1">{{ invoice.header.name }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1"> روش تسویه</div>
                        <div class="text-gray px-1">{{ invoice.header.setm_fa }}</div>
                    </div>

                    <div class="flex flex-row border " v-if="invoice.header.Setm==='3'">
                        <div class="border-l px-1"> مبلغ پرداختی نقدی</div>
                        <div class="text-gray px-1">{{ invoice.header.cap_be }}</div>
                    </div>

                    <div class="flex flex-row border " v-if="invoice.header.Setm==='3'">
                        <div class="border-l px-1">مبلغ پرداختی نسیه</div>
                        <div class="text-gray px-1">{{ invoice.header.insp_be }}</div>
                    </div>


                    <div class="flex flex-row border ">
                        <div class="border-l px-1"> شماره/شناسه
                            ملی/شناسه مشاركت
                            مدنی/كد فراگیر خریدار
                        </div>
                        <div class="text-gray px-1">{{ invoice.header.Bid }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1">نوع شخص خریدار</div>
                        <div class="text-gray px-1">{{ invoice.header.tob_fa }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1">تاریخ صدور</div>
                        <div class="text-gray px-1">{{ invoice.header.indatim_fa }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1">شماره منحصر به فرد مالیاتی </div>
                        <div class="text-gray px-1">{{ invoice.header.Taxid }}</div>
                    </div>
                    <div class="flex flex-row border " v-if="invoice.type!=='main'">
                        <div class="border-l px-1">شماره منحصر به فرد مالیاتی مرجع </div>
                        <div class="text-gray px-1">{{ invoice.header.Irtaxid }}</div>
                    </div>
                </div>
            </div>

        </div>
        <div class="border rounded p-2 mb-2 w-full " v-if="invoice">

            <div class="flex flex-row ">


                <div class="w-full p-2 text-xs ">

                    <table>
                        <tr>
                            <th>کد کالا</th>
                            <th>شرح کالا یا خدمات</th>
                            <th>تعداد/مقدار</th>
                            <th>واحد اندازه گیری</th>
                            <th>مبلغ واحد(ریال)</th>
                            <th>مبلغ کل(ریال)</th>
                            <th>مبلغ تخفیف(ریال)</th>
                            <th>مبلغ کل پس از تخفیف(ریال)</th>
                            <th>جمع مالیات و عوارض (ریال)</th>
                            <th>جمع مبلغ کل بعلاوه جمع مالیات و عوارض (ریال)</th>

                        </tr>

                        <tr v-for="body in invoice.bodies">
                            <td>{{ body.Sstid }}</td>
                            <td>{{ body.Sstt }}</td>
                            <td>{{ body.Am }}</td>
                            <td>{{ body.mu_fa }}</td>
                            <td>{{ body.fee_be }}</td>
                            <td>{{ body.res_fee_be }}</td>
                            <td>{{ body.dis_be }}</td>
                            <td>{{ body.adis_be }}</td>
                            <td>{{ body.vam_be }}</td>
                            <td>{{ body.tsstam_be }}</td>
                        </tr>

                        <tr v-if="invoice" class=" text-sm text-white" style="background-color: darkcyan!important;">
                            <td>جمع</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>{{ invoice.total_res_fee_be }}</td>
                            <td>{{ invoice.total_dis_be }}</td>
                            <td>{{ invoice.total_adis_be }}</td>
                            <td>{{ invoice.total_vam_be }}</td>
                            <td>{{ invoice.total_tsstam_be }}</td>
                        </tr>
                    </table>


                </div>
            </div>

        </div>


        <invoice-portal-show-payments :payments="invoice.payments" ></invoice-portal-show-payments>
        <div v-if="invoice.message != null">
            <div class=" rounded p-2 mb-2 w-full mt-10 text-blue">
                {{ invoice.message }}
            </div>
        </div>
    </div>
</template>

<script>
export default {

    props: [
        'invoice',

    ],
    data() {


        return {
            seller: null
        }
    },

    created() {
        if (this.invoice.moadian_user.name != undefined && this.invoice.moadian_user.name != null) {
            this.seller = this.invoice.moadian_user.name
        }
    },

    methods: {},


}
</script>

