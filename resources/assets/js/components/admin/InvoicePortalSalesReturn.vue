<template>
    <div>
        <div class="border rounded p-2 mb-2 w-full " v-if="setHeaderInvoice">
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
                        <div class="text-gray px-1">{{ headerDataResult.inty_fa }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1">موضوع صورتحساب</div>
                        <div class="text-gray px-1">{{ headerDataResult.ins_fa }}</div>
                    </div>
                    <div class="flex flex-row border ">
                        <div class="border-l px-1">الگو صورتحساب</div>
                        <div class="text-gray px-1">{{ headerDataResult.inp_fa }}</div>
                    </div>
                    <div class="flex flex-row border ">
                        <div class="border-l px-1">نام شخص</div>
                        <div class="text-gray px-1">{{ headerDataResult.name }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1"> روش تسویه</div>
                        <div class="text-gray px-1">{{ headerDataResult.setm_fa }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1"> شماره/شناسه
                            ملی/شناسه مشاركت
                            مدنی/كد فراگیر خریدار
                        </div>
                        <div class="text-gray px-1">{{ headerDataResult.Bid }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1">نوع شخص خریدار</div>
                        <div class="text-gray px-1">{{ headerDataResult.tob_fa }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1">تاریخ صدور</div>
                        <div class="text-gray px-1">{{ headerDataResult.indatim_fa }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div @click="editHeader()" v-html="icon.edit"
                             class="text-center  rhc-btn  cursor-pointer   bg-yellow  text-black mt-10 mb-2 p-5 mx-auto"></div>

                    </div>
                </div>
            </div>

        </div>
        <div class="border rounded p-2 mb-2 w-full " v-if="setBodyInvoice && (bodyDataResult.length > 0)">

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
                            <th>عملیات</th>
                        </tr>

                        <tr v-for="body in bodyDataResult">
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
                            <td>
                                <div class="flex flex-row justify-between">
                                    <div @click="editBody(body.id)"
                                         class=" rouneded text-black text-center bg-yellow  rhc-btn  cursor-pointer"
                                         v-html="icon.edit">
                                    </div>
                                    <div @click="removeBody(body.id)" v-html="icon.delete"
                                         class=" rouneded text-white mr-4 text-center bg-red  rhc-btn  cursor-pointer"></div>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="setInvoice" class=" text-sm text-white" style="background-color: darkcyan!important;">
                            <td>جمع</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>{{ invoiceDataResult.total_res_fee_be }}</td>
                            <td>{{ invoiceDataResult.total_dis_be }}</td>
                            <td>{{ invoiceDataResult.total_adis_be }}</td>
                            <td>{{ invoiceDataResult.total_vam_be }}</td>
                            <td>{{ invoiceDataResult.total_tsstam_be }}</td>
                            <td></td>
                        </tr>
                    </table>
                </div>
            </div>

        </div>

        <div class="border rounded p-2 mb-2 w-1/2 mx-auto " v-if="!setHeaderInvoice">
            <div class="bg-blue text-center text-white p-1 m-2">سرآمد صورت حساب</div>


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
                        {{ 'فروشنده' }} :
                    </label>
                </div>
                <div class="md:w-2/3">

                    <select class="multiselect__input w-full p-2 rhc-form-control " @change="preventChangeHeader"
                            :class="[notNullCheckCond === true ? (moadian_user_id===null?'border border-red':''):'']"
                            name="moadian_user_id"
                            v-model="moadian_user_id">
                        <option disabled value="">انتخاب کنید</option>
                        <option v-for="moadianUserItem in  moadianuserlist" :value="moadianUserItem.id">
                            {{ moadianUserItem.name }}
                        </option>

                    </select>
                </div>


            </div>
            <div class="md:flex md:items-center mb-6" dir="rtl">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'نوع صورتحساب' }} :
                    </label>
                </div>
                <div class="md:w-2/3">

                    <select class="multiselect__input w-full p-2 rhc-form-control " @change="preventChangeHeader"
                            :class="[notNullCheckCond === true ? (inty===null?'border border-red':''):'']"
                            name="inty"
                            v-model="inty">
                        <option disabled value="">انتخاب کنید</option>
                        <option v-for="intyItem in  intylist" :value="intyItem.id">{{ intyItem.name }}</option>

                    </select>
                </div>


            </div>
            <div class="md:flex md:items-center mb-6" dir="rtl">


                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'الگو' }} :
                    </label>
                </div>
                <div class="md:w-2/3">

                    <select class="multiselect__input w-full p-2 rhc-form-control " @change="preventChangeHeader"
                            :class="[notNullCheckCond === true ? (pattern===null?'border border-red':''):'']"

                            name="pattern" v-model="pattern">
                        <option disabled value="">انتخاب کنید</option>
                        <option v-for="patternItem in  patternlist" :value="patternItem.id">{{
                                patternItem.name
                            }}
                        </option>

                    </select>
                </div>


            </div>

            <div class="md:flex md:items-center mb-6" dir="rtl">


                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'خریدار' }} :
                    </label>
                </div>
                <div class="md:w-2/3">

                    <select class="multiselect__input w-full p-2 rhc-form-control " @change="preventChangeHeader"
                            :class="[notNullCheckCond === true ? (customer===null?'border border-red':''):'']"

                            name="customer" v-model="customer">
                        <option disabled value="">انتخاب کنید</option>
                        <option v-for="customerItem in  customerlist" :value="customerItem.id">{{
                                customerItem.name
                            }}
                        </option>

                    </select>
                </div>


            </div>

            <div class="md:flex md:items-center mb-6" dir="rtl">
                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'روش تسویه' }} :
                    </label>
                </div>
                <div class="md:w-2/3">

                    <select class="multiselect__input w-full p-2 rhc-form-control " @change="preventChangeHeader"

                            :class="[notNullCheckCond === true ? (settlementmethod===null?'border border-red':''):'']"
                            name="settlement_method"
                            v-model="settlementmethod">
                        <option disabled value="">انتخاب کنید</option>
                        <option v-for="settlementmethodItem in  settlementmethodlist" :value="settlementmethodItem.id">
                            {{ settlementmethodItem.name }}
                        </option>

                    </select>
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
                        type="datetime"
                        :min="invoice.parent_sales_return.header.Indatim"
                    ></date-picker>
                </div>
            </div>

            <div class="mt-2 text-center">
                <span @click="addHeader()" class="px-4  py-2  rounded text-white bg-blue cursor-pointer">
                    ثبت
                </span>
            </div>
        </div>

        <div class="border rounded p-2 mb-2 w-1/2 mx-auto" v-if="setHeaderInvoice&& editableBody">
            <div class="bg-blue text-center text-white p-1 m-2">بدنه صورت حساب</div>

            <div class="border rounded p-2 mb-2">

                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'کالا/خدمت' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">

                        <select class="multiselect__input w-full p-2 rhc-form-control " @change="preventChangeBody"
                                :class="[notNullCheckCond === true ? (productportal===null?'border border-red rounded':''):'']"
                                name="productportal"
                                v-model="productportal">
                            <option disabled value="">انتخاب کنید</option>
                            <option v-for="productportalItem in  productportallist" :value="productportalItem.id">
                                {{ productportalItem.name }}
                            </option>

                        </select>
                    </div>
                </div>


                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'تعداد/مقدار' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="number" name="Am" class="multiselect__input w-full p-2 rhc-form-control "
                               @change="preventChangeBody"
                               :class="[notNullCheckCond === true ? (Am===null?'border border-red rounded':''):'']"

                               v-model="Am">

                    </div>
                </div>

                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'مبلغ واحد' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="text" name="Fee" class="multiselect__input w-full p-2 rhc-form-control "
                               @change="preventChangeBody"
                               :class="[notNullCheckCond === true ? (Fee===null?'border border-red rounded':''):'']"
                               v-model="Fee">

                    </div>
                </div>
                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'نرخ مالیات بر ارزش افزوده' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">

                        <select class="multiselect__input w-full p-2 rhc-form-control " @change="preventChangeBody"
                                :class="[notNullCheckCond === true ? (Vra===null?'border border-red rounded':''):'']"
                                name="Vra"
                                v-model="Vra">
                            <option disabled value="">انتخاب کنید</option>
                            <option v-for="vraItem in  vralist" :value="vraItem.id">
                                {{ vraItem.name }}
                            </option>

                        </select>
                    </div>
                </div>
                <div class="md:flex md:items-center mb-6" dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'دارای تخفیف' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="checkbox" name="hasDis" class="multiselect__input w-fit p-2   " :value="true"
                               @change="preventChangeBody"
                               v-model="hasDis">

                    </div>
                </div>

                <div class="md:flex md:items-center mb-6" dir="rtl" v-if="hasDis">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'مبلغ تخفیف' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="text" name="Dis" class="multiselect__input w-full p-2 rhc-form-control "
                               @change="preventChangeBody"
                               v-model="Dis">

                    </div>
                </div>


            </div>

            <div class="mt-10 text-center">
             <span @click="updateBody()"
                   class="p-2 border border-blue rounded text-blue w-fit hover:bg-blue  hover:text-white cursor-pointer">
                ثبت
             </span>
            </div>
        </div>

        <invoice-portal-show-payments :payments="invoice.payments"></invoice-portal-show-payments>

        <div class="     mb-2 w-1/6 mx-auto mt-8" v-if="setBodyInvoice && (bodyDataResult.length > 0)">

            <div class="text-center text-white rounded  bg-green cursor-pointer  hover:bg-green-dark   p-2 "
                 @click="submitInvoice">ثبت نهایی
                فاکتور
            </div>


        </div>

        <div class="mb-2 w-1/6 mx-auto mt-8">

            <div v-if="setHeaderInvoice"
                 class="text-center text-white rounded  bg-red cursor-pointer  hover:bg-red-dark   p-2 "
                 @click="resetInvoice">انصراف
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
        'moadianuserlist',
        'intylist',
        'patternlist',
        'subjectlist',
        'customerlist',
        'settlementmethodlist',
        'productportallist',
        'vralist',
    ],
    data() {


        return {
            body: 1,
            moadian_user_id: null,
            inty: null,
            pattern: null,
            subject: null,
            customer: null,
            settlementmethod: null,
            Indatim: null,
            serial_number: null,

            productportal: null,
            Am: null,
            Fee: null,
            Dis: null,
            hasDis: false,
            Vra: null,

            store_url: '/invoice_portals/invoice_portals',
            updated_header_url: '/invoice_portals/invoice_portals/updateHeader/',
            updated_body_url: '/invoice_portals/invoice_portals/updateInvoiceBody/',
            notNullCheckCond: false,

            setHeaderInvoice: false,
            headerDataResult: {},
            setBodyInvoice: false,
            bodyDataResult: {},
            setInvoice: false,
            editableBody: false,
            invoiceDataResult: {},
            activeEditableBody: {},
            icon: {
                edit: `
                                    <svg class="fill-current w-4 my-auto h-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 451.44500732421875 451.44500732421875"><path d="M131 411.018l-90.569-90.569L290.78 70.101l90.57 90.569zm308.723-351.18l-48.115-48.114C379.885 0 360.05.828 347.304 13.574l-45.202 45.203 90.569 90.568 45.202-45.202c12.743-12.746 13.572-32.582 1.85-44.305zM32.021 334.697L0 451.445l116.737-32.021z"/></svg>
                    `,
                delete: `
          <svg class="fill-current w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1100 1300" ><path d="M400 0h300q41 0 70.5 29.5T800 100v100h275q10 0 17.5 7.5t7.5 17.5v75H0v-75q0-10 7.5-17.5T25 200h275V100q0-41 29.5-70.5T400 0zm0 100v100h300V100H400zm600 300v800q0 41-29.5 70.5T900 1300H200q-41 0-70.5-29.5T100 1200V400h900zM200 500v700h100V500H200zm200 0v700h100V500H400zm200 0v700h100V500H600zm200 0v700h100V500H800z"></path></svg>
          `
            },
            seller: null,
            errors: {},
        }
    },

    created() {

        this.regenerate()

    },

    methods: {
        getHeaderInvoice(id) {
            axios.get(this.store_url + '/showInvoiceHeader/' + id).then(function (response) {
                this.setHeaderInvoice = true
                this.headerDataResult = response.data

                if (this.headerDataResult.invoice_portal.moadian_user.name != undefined && this.headerDataResult.invoice_portal.moadian_user.name != null) {
                    this.seller = this.headerDataResult.invoice_portal.moadian_user.name
                }

            }.bind(this))
                .catch(function (res) {

                    this.setHeaderInvoice = false
                    this.headerDataResult = {}
                })
        },
        getBodyInvoice(id) {
            axios.get(this.store_url + '/showInvoiceBodies/' + id)
                .then(response => {

                    this.setBodyInvoice = true
                    this.bodyDataResult = response.data
                }).catch(function (error) {

                this.setBodyInvoice = false
                this.bodyDataResult = {}
            })
        },
        getInvoice(id) {
            axios.get(this.store_url + '/' + id).then(function (response) {

                this.setInvoice = true
                this.invoiceDataResult = response.data

            }.bind(this)).catch(function (res) {

                this.setInvoice = false
                this.invoiceDataResult = {}
            })
        },
        notNullCheck(list) {

            return !(list.filter(item => item === null).length > 0);
        },
        addHeader() {
            this.editableBody = false
            this.notNullCheckCond = true
            var headerDatalist = [
                this.inty,
                this.pattern,
                this.Indatim,
                this.customer,
                this.settlementmethod,
                this.serial_number,
            ]

            if (this.notNullCheck(headerDatalist)) {

                this.notNullCheckCond = false
                var data = {
                    'indatim': this.Indatim,
                    'settlementmethod': this.settlementmethod,
                    'serial_number': this.serial_number,
                };

                axios.put(this.updated_header_url + this.invoice.header.id, data).then(response => {


                    this.setHeaderInvoice = true
                    this.headerDataResult = response.data.result


                    if (this.headerDataResult.invoice_portal.moadian_user.name != undefined && this.headerDataResult.invoice_portal.moadian_user.name != null) {
                        this.seller = this.headerDataResult.invoice_portal.moadian_user.name
                    }
                    this.regenerate()
                }).catch((error) => {

                    if (error.response && error.response.status === 422) {
                        this.errors = error.response.data.errors;

                        setTimeout(() => {
                            this.errors = {};
                        }, 5000);
                    }
                });
            }
        },
        updateBody() {
            this.notNullCheckCond = true
            var bodyDatalist = [
                this.Am,
                this.Fee,
                this.Vra,
            ];

            if (this.notNullCheck(bodyDatalist)) {
                this.notNullCheckCond = false

                var data = {
                    'Am': this.Am,
                    'Fee': this.Fee,
                    'Dis': this.Dis,
                    'hasDis': this.hasDis,
                    'Vra': this.Vra,
                };

                axios.put(this.updated_body_url + this.activeEditableBody.id, data).then(function (response) {

                    this.setBodyInvoice = true


                    this.productportal = null;
                    this.Am = null;
                    this.Fee = null;
                    this.Vra = null;
                    this.Dis = null;
                    this.hasDis = false;


                    this.editableBody = false;
                    this.regenerate()
                    flash('با موفقیت بروزرسانی شد', 'success')

                }.bind(this))
            }
        },
        editBody(id) {
            this.editableBody = false
            axios.get(this.store_url + '/showInvoiceBody/' + id).then(function (response) {

                this.productportal = response.data.product_portal_id
                this.Am = response.data.Am
                this.Fee = response.data.Fee
                this.Dis = response.data.Dis
                this.hasDis = response.data.hasDis
                this.Vra = response.data.Vra

                this.editableBody = true
                this.activeEditableBody = response.data
            }.bind(this))
        },
        removeBody(id) {

            if (this.bodyDataResult.length > 1) {


                axios.delete(this.store_url + '/deleteBody/' + id).then(function (response) {

                    flash('با موفقیت حذف شد', 'success')

                    this.regenerate()
                }.bind(this))
            }
        },
        submitInvoice() {

            if (this.invoice.id !== null) {

                axios.get(this.store_url + '/submitInvoice/' + this.invoice.id).then(function (response) {

                    flash('فاکتور با موفقیت ثبت شد', 'success')

                    localStorage.removeItem('invoice_portal_id' + window.App.userId)

                    window.location.href = this.store_url
                }.bind(this))
            }
        },
        resetInvoice() {

            if (this.invoice.id !== null) {

                axios.delete(this.store_url + '/' + this.invoice.id).then(function (response) {

                    flash('فاکتور با موفقیت حذف شد', 'success')


                    window.location.href = this.store_url
                }.bind(this))
            }
        },

        editHeader() {

            this.setHeaderInvoice = false
        },
        preventChangeHeader() {

            this.moadian_user_id = this.invoice.moadian_user_id
            this.inty = this.invoice.header.Inty
            this.pattern = this.invoice.header.Inp


            this.customer = this.invoice.customer_id
            this.settlementmethod = this.invoice.header.Setm


        },

        preventChangeBody() {

            this.productportal = this.activeEditableBody.product_portal_id
            if (this.Am > this.activeEditableBody.Am) {
                this.Am = this.activeEditableBody.Am

            }
            this.Fee = this.activeEditableBody.Fee
            this.Vra = this.activeEditableBody.Vra

            this.Dis = this.activeEditableBody.Dis

        },

        regenerate() {

            if (this.invoice !== null) {

                this.moadian_user_id = this.invoice.moadian_user_id
                this.inty = this.invoice.header.Inty
                this.pattern = this.invoice.header.Inp


                this.customer = this.invoice.customer_id
                this.settlementmethod = this.invoice.header.Setm


                this.getHeaderInvoice(this.invoice.id)

                this.getBodyInvoice(this.invoice.id)


                this.getInvoice(this.invoice.id)
            }
        }
    },


}
</script>

