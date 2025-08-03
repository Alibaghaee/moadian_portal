<template>

    <div>
        <div class="border rounded p-2 mb-2 w-full " v-if="payments.length > 0">

            <div class="flex flex-row ">


                <div class="w-full p-2 text-xs ">

                    <table>
                        <tr>
                            <th>شماره سوییچ پرداخت</th>
                            <th>شماره پذیرنده فروشگاهی</th>
                            <th> شماره پایانه</th>
                            <th>شماره پیگیری</th>
                            <th>شماره كارت پرداخت كننده صورتحساب</th>
                            <th>شماره شناسه پرداخت كننده صورتحساب</th>
                            <th>تاریخ و زمان</th>

                            <th>عملیات</th>
                        </tr>

                        <tr v-for="payment in payments">
                            <td>{{ payment.Iinn }}</td>
                            <td>{{ payment.Acn }}</td>
                            <td>{{ payment.Trmn }}</td>
                            <td>{{ payment.Trn }}</td>
                            <td>{{ payment.Pcn }}</td>
                            <td>{{ payment.Pid }}</td>
                            <td>{{ payment.pdt_fa }}</td>

                            <td @click="removePayment(payment.id)" v-html="icon.delete"
                                class="text-red cursor-pointer"></td>
                        </tr>
                    </table>


                </div>
            </div>

        </div>

        <div class="border rounded p-2 mb-2 w-2/3 mx-auto">
            <div class="bg-blue text-center text-white p-1 m-2">اطالاعات پرداخت صورت حساب</div>

            <div class="border rounded p-2 mb-2 mx-2">


                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'شماره سوییچ پرداخت' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="text" name="Iinn" class="multiselect__input w-full p-2 rhc-form-control "


                               v-model="Iinn">

                    </div>
                </div>

                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'شماره پذیرنده فروشگاهی' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="text" name="Acn" class="multiselect__input w-full p-2 rhc-form-control "


                               v-model="Acn">

                    </div>
                </div>

                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ ' شماره پایانه' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="text" name="Trmn" class="multiselect__input w-full p-2 rhc-form-control "


                               v-model="Trmn">

                    </div>
                </div>

                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'شماره پیگیری' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="text" name="Trn" class="multiselect__input w-full p-2 rhc-form-control "


                               v-model="Trn">

                    </div>
                </div>

                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'شماره كارت پرداخت كننده صورتحساب' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="text" name="Pcn" class="multiselect__input w-full p-2 rhc-form-control "


                               v-model="Pcn">

                    </div>
                </div>

                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'شماره شناسه پرداخت كننده صورتحساب' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="text" name="Pid" class="multiselect__input w-full p-2 rhc-form-control "

                               v-model="Pid">
                    </div>
                </div>
                <div class="md:flex md:items-center mb-6" dir="rtl">
                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'تاریخ و زمان پرداخت صورتحساب' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3"
                         :class="[notNullCheckCond === true ? (Pdt===null?'border border-red rounded':''):'']">

                        <date-picker
                            id="تاریخ و زمان پرداخت صورتحساب"
                            v-model="Pdt"
                            @input=""
                            format="YYYY-MM-DD HH:mm:ss"
                            display-format="dddd jDD jMMMM jYYYY"
                            color="#3490dc"
                            :editable="true"
                            :disabled="false"
                            type="datetime"
                        ></date-picker>
                    </div>
                </div>

            </div>

            <div class="mt-10 text-center mb-2">
             <span @click="addPayment()"
                   class="p-2 border border-blue rounded text-blue w-fit hover:bg-blue  hover:text-white cursor-pointer">
                 +افزودن
             </span>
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
            payments: {},
            store_url: '/invoice_portals/invoice_portals',
            notNullCheckCond: false,
            Iinn: null,
            Acn: null,
            Trmn: null,
            Trn: null,
            Pcn: null,
            Pid: null,
            Pdt: null,

            icon: {
                delete: `
          <svg class="fill-current w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1100 1300" ><path d="M400 0h300q41 0 70.5 29.5T800 100v100h275q10 0 17.5 7.5t7.5 17.5v75H0v-75q0-10 7.5-17.5T25 200h275V100q0-41 29.5-70.5T400 0zm0 100v100h300V100H400zm600 300v800q0 41-29.5 70.5T900 1300H200q-41 0-70.5-29.5T100 1200V400h900zM200 500v700h100V500H200zm200 0v700h100V500H400zm200 0v700h100V500H600zm200 0v700h100V500H800z"></path></svg>
          `
            },
            errors: {},

        }
    },

    created() {
        this.showPayments()
    },
    methods: {
        notNullCheck(list) {

            return !(list.filter(item => item === null).length > 0);
        },
        showPayments() {

            if (this.invoice.id !== undefined && this.invoice.id != null) {

                axios.get(this.store_url + '/showInvoicePayments/' + this.invoice.id)
                    .then(response => {


                        this.payments = response.data


                    }).catch((error) => {
                    this.payments = {}
                    if (error.response && error.response.status === 422) {
                        this.errors = error.response.data.errors;

                        setTimeout(() => {
                            this.errors = {};
                        }, 5000);
                    }
                });
            }

        },
        addPayment() {
            this.notNullCheckCond = true
            var paymentDatalist = [
                // this.Iinn,
                // this.Acn,
                // this.Trmn,
                // this.Trn,
                // this.Pcn,
                // this.Pid,
                this.Pdt,
            ];

            if (this.notNullCheck(paymentDatalist)) {
                this.notNullCheckCond = false

                var data = {
                    'invoice_payment': true,
                    'invoice_portal_id': this.invoice.id,
                    'Iinn': this.Iinn,
                    'Acn': this.Acn,
                    'Trmn': this.Trmn,
                    'Trn': this.Trn,
                    'Pcn': this.Pcn,
                    'Pid': this.Pid,
                    'Pdt': this.Pdt,
                };

                axios.post(this.store_url, data).then(function (response) {


                    this.Iinn = null
                    this.Acn = null
                    this.Trmn = null
                    this.Trn = null
                    this.Pcn = null
                    this.Pid = null
                    this.Pdt = null

                    flash('با موفقیت اضافه شد', 'success')
                    this.showPayments()
                }.bind(this))
            }
        },
        removePayment(id) {
            axios.delete(this.store_url + '/deletePayment/' + id).then(function (response) {

                flash('با موفقیت حذف شد', 'success')
                this.showPayments()
            }.bind(this))
        },

    }
}

</script>

