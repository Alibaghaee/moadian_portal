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
<!--                    <div class="flex flex-row border ">-->
<!--                        <div class="border-l px-1">شماره</div>-->
<!--                        <div class="text-gray px-1">{{ invoice.id }}</div>-->
<!--                    </div>-->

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

        <invoice-portal-show-payments :payments="invoice.payments"></invoice-portal-show-payments>

        <div class="border rounded p-2 mb-2 w-1/2 mx-auto">

            <div class="md:flex md:items-center mb-6" dir="rtl">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'سریال صورتحساب' }} :
                    </label>
                </div>
                <div class="md:w-2/3">
                    <input type="number" name="serial_number" class="multiselect__input w-full p-2 rhc-form-control "
                           :class="[notNullCheckCond === true ? (serial_number===null?'border border-red rounded':''):'']"

                           v-model="serial_number">

                </div>
            </div>
            <div class="md:flex md:items-center mb-6" dir="rtl">
                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'تاریخ صدور' }} :
                    </label>
                </div>
                <div class="md:w-2/3"
                     :class="[notNullCheckCond === true ? (Indatim===null?'border border-red rounded':''):'']">

                    <date-picker
                        id="تاریخ صدور"
                        v-model="Indatim"
                        @input=""
                        format="YYYY-MM-DD HH:mm:ss"
                        display-format="dddd jDD jMMMM jYYYY"
                        color="#3490dc"
                        :editable="true"
                        :disabled="false"
                        :min="Indatim"
                        type="datetime"
                    ></date-picker>
                </div>
            </div>

            <div v-if="(invoice.type !== 'ebtal') && invoice.ebtal_id == null"
                 class="w-full lg:w-1/2   text-center hover:bg-blue cursor-pointer text-white bg-red  py-1 mx-auto block mt-16"
                 @click="submitEbtal()"
            >ابطال
            </div>
        </div>

        <div v-if="Object.keys(errors).length">
            <div>
                <div v-for="(errorMessages, field) in errors" :key="field">

                    <ul class="hide-after-5s">
                        <li v-for="(errorMessage, index) in errorMessages" :key="index">
                            <span class="px-6  py-2 rounded text-white  bg-red w-fit error">{{ errorMessage }}</span>
                        </li>
                    </ul>
                </div>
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
            seller: null,
            Indatim: null,
            serial_number: null,
            notNullCheckCond: false,
            errors: {},

        }
    },

    created() {
        if (this.invoice.moadian_user.name != undefined && this.invoice.moadian_user.name != null) {
            this.seller = this.invoice.moadian_user.name
        }

        if (this.invoice.header.Indatim != undefined && this.invoice.header.Indatim != null) {
            this.Indatim = this.invoice.header.Indatim
        }
    },

    methods: {
        notNullCheck(list) {

            return !(list.filter(item => item === null).length > 0);
        },
        submitEbtal() {

            this.notNullCheckCond = true
            var headerDatalist = [
                this.Indatim,
                this.serial_number,
            ]
            var data = {
                'Indatim': this.Indatim,
                'serial_number': this.serial_number,
            };
            if (this.notNullCheck(headerDatalist)) {

                this.notNullCheckCond = false
                axios.post(this.invoice.ebtal_uri, data)
                    .then(response => {

                        if (response.data.result) {

                            flash('با موفقیت ابطال شد', 'success')

                            window.location.href = this.invoice.index_uri
                        }
                    }).catch((error) => {

                    if (error.response && error.response.status === 422) {
                        this.errors = error.response.data.errors;
                        setTimeout(() => {
                            this.errors = {};
                        }, 5000);
                    }
                });
            }
        }
    },


}
</script>

