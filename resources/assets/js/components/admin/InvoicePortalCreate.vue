<template>
    <div>


        <div class="border rounded p-2 mb-2 w-full " v-if="setHeaderInvoice">
            <div class="bg-blue text-center text-white p-1 m-2">سرآمد صورت حساب</div>
            <div class="flex flex-row ">


                <div class="grid grid-cols-2 p-2 mx-auto">
                    <div class="flex flex-row border ">
                        <div class="border-l px-1">سریال صورتحساب</div>
                        <div class="text-gray px-1">{{ headerDataResult.invoice_portal.serial_number }}</div>
                    </div>
                    <!--                    <div class="flex flex-row border ">-->
                    <!--                        <div class="border-l px-1">شماره</div>-->
                    <!--                        <div class="text-gray px-1">{{ headerDataResult.invoice_portal.id }}</div>-->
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

                    <div class="flex flex-row border " v-if="headerDataResult.Inp==='4'">
                        <div class="border-l px-1">شناسه یکتای ثبت قرارداد فروشنده</div>
                        <div class="text-gray px-1">{{ headerDataResult.Crn }}</div>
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


                    <div class="flex flex-row border " v-if="headerDataResult.Setm==='3'">
                        <div class="border-l px-1"> مبلغ پرداختی نقدی</div>
                        <div class="text-gray px-1">{{ headerDataResult.cap_be }}</div>
                    </div>

                    <div class="flex flex-row border " v-if="headerDataResult.Setm==='3'">
                        <div class="border-l px-1">مبلغ پرداختی نسیه</div>
                        <div class="text-gray px-1">{{ headerDataResult.insp_be }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1">مالیات موضوع ماده 17</div>
                        <div class="text-gray px-1">{{ headerDataResult.Tax17 }}</div>
                    </div>
                    <div class="flex flex-row border ">
                        <div class="border-l px-1">كد شعبه فروشنده</div>
                        <div class="text-gray px-1">{{ headerDataResult.Sbc }}</div>
                    </div>

                    <div class="flex flex-row border ">
                        <div class="border-l px-1">كد شعبه خریدار</div>
                        <div class="text-gray px-1">{{ headerDataResult.Bbc }}</div>
                    </div>
                    <div class="flex flex-row border ">
                        <div class="border-l px-1">تاریخ صدور</div>
                        <div class="text-gray px-1">{{ headerDataResult.indatim_fa }}</div>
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
                            <th v-if="headerDataResult.Inp==='4'">شناسه یکتای ثبت قرارداد حق العمل کاری</th>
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
                            <td>{{ body.Bsrn }}</td>
                            <td @click="removeBody(body.id)" v-html="icon.delete" class="text-red cursor-pointer"></td>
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
                            <td v-if="headerDataResult.Inp==='4'"></td>
                        </tr>
                    </table>


                </div>
            </div>

        </div>

        <div class="border rounded p-2 mb-2 w-2/3 mx-auto " v-if="!setHeaderInvoice">
            <div class="bg-blue text-center text-white p-1 m-2">سرآمد صورت حساب</div>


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
                    ></date-picker>
                </div>
            </div>

            <div class="md:flex md:items-center mb-6" dir="rtl">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'موضوع صورتحساب' }} :
                    </label>
                </div>
                <div class="md:w-2/3">

                    <select class="multiselect__input w-full p-2 rhc-form-control "
                            :class="[notNullCheckCond === true ? (inty===null?'border border-red':''):'']"
                            name="subject"
                            v-model="subject">
                        <option disabled value="">انتخاب کنید</option>
                        <option v-for="subjectItem in  subjectlist" :value="subjectItem.id">{{
                                subjectItem.name
                            }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="md:flex md:items-center mb-6" dir="rtl">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4" v-if="subject===1">
                        {{ 'سریال صورتحساب' }} :
                    </label>

                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4" v-else>
                        {{ 'سریال صورتحساب ارجاعی' }} :
                    </label>
                </div>
                <div class="md:w-2/3">
                    <input type="number" name="serial_number" class="multiselect__input w-full p-2 rhc-form-control "
                           :class="[notNullCheckCond === true ? (serial_number===null?'border border-red rounded':''):'']"

                           v-model="serial_number">

                </div>
            </div>

            <div class="md:flex md:items-center mb-6" dir="rtl" v-if="subject!==1 && subject!==null">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'شماره منحصر به فرد مالیاتی مرجع' }} :
                    </label>


                </div>
                <div class="md:w-2/3">
                    <input type="text" name="Irtaxid" class="multiselect__input w-full p-2 rhc-form-control "
                           :class="[notNullCheckCond === true ? (Irtaxid===null?'border border-red rounded':''):'']"

                           v-model="Irtaxid">

                </div>
            </div>


            <div class="md:flex md:items-center mb-6" dir="rtl">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'نوع صورتحساب' }} :
                    </label>
                </div>
                <div class="md:w-2/3">

                    <select class="multiselect__input w-full p-2 rhc-form-control "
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
                    <select class="multiselect__input w-full p-2 rhc-form-control "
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
                        {{ 'فروشنده' }} :
                    </label>
                </div>
                <div class="md:w-2/3">

                    <select class="multiselect__input w-full p-2 rhc-form-control "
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
                        {{ 'خریدار' }} :
                    </label>
                </div>
                <div class="md:w-2/3">

                    <select class="multiselect__input w-full p-2 rhc-form-control "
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


            <div class="md:flex md:items-center mb-6" dir="rtl" v-if="pattern===4">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'شناسه یکتای ثبت قرارداد فروشنده' }} :
                    </label>
                </div>
                <div class="md:w-2/3">
                    <input type="number" name="Crn" class="multiselect__input w-full p-2 rhc-form-control "
                           :class="[notNullCheckCond === true ? (Crn===null?'border border-red rounded':''):'']"

                           v-model="Crn">

                </div>
            </div>

            <div class="md:flex md:items-center mb-6" dir="rtl" v-if="pattern===6">
                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'نوع پرواز' }} :
                    </label>
                </div>
                <div class="md:w-2/3">
                    <select class="multiselect__input w-full p-2 rhc-form-control "
                            :class="[notNullCheckCond === true ? (Ft===null?'border border-red':''):'']"

                            name="Ft" v-model="Ft">
                        <option disabled value="">انتخاب کنید</option>
                        <option v-for="ftItem in  ftlist" :value="ftItem.id">{{
                                ftItem.name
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

                    <select class="multiselect__input w-full p-2 rhc-form-control "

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


            <div class="md:flex md:items-center mb-6" dir="rtl" v-if="settlementmethod===3">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ ' مبلغ پرداختی نقدی' }} :
                    </label>
                </div>
                <div class="md:w-2/3">
                    <input type="number" name="Cap" class="multiselect__input w-full p-2 rhc-form-control "
                           :class="[notNullCheckCond === true ? (Cap===null?'border border-red rounded':''):'']"

                           v-model="Cap">

                </div>
            </div>

            <div class="md:flex md:items-center mb-6" dir="rtl" v-if="settlementmethod===3">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'مبلغ پرداختی نسیه' }} :
                    </label>
                </div>
                <div class="md:w-2/3">
                    <input type="number" name="Insp" class="multiselect__input w-full p-2 rhc-form-control "
                           :class="[notNullCheckCond === true ? (Insp===null?'border border-red rounded':''):'']"

                           v-model="Insp">

                </div>
            </div>
            <div class="md:flex md:items-center mb-6" dir="rtl">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'مالیات موضوع ماده 17' }} :
                    </label>
                </div>
                <div class="md:w-2/3">
                    <input type="number" name="Tax17" class="multiselect__input w-full p-2 rhc-form-control "


                           v-model="Tax17">

                </div>
            </div>

            <div class="md:flex md:items-center mb-6" dir="rtl">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'كد شعبه فروشنده' }} :
                    </label>
                </div>
                <div class="md:w-2/3">
                    <input type="text" name="Sbc" class="multiselect__input w-full p-2 rhc-form-control "
                           v-model="Sbc">

                </div>
            </div>

            <div class="md:flex md:items-center mb-6" dir="rtl">

                <div class="md:w-1/4">
                    <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                        {{ 'كد شعبه خریدار' }} :
                    </label>
                </div>
                <div class="md:w-2/3">
                    <input type="text" name="Bbc" class="multiselect__input w-full p-2 rhc-form-control "
                           v-model="Bbc">

                </div>
            </div>


            <div class="mt-2  mb-2 text-center">
                <span @click="addHeader()" class="px-4  py-2  rounded text-white bg-blue cursor-pointer">
                    ثبت
                </span>
            </div>
        </div>

        <div class="border rounded p-2 mb-2 w-2/3 mx-auto" v-if="setHeaderInvoice">
            <div class="bg-blue text-center text-white p-1 m-2">بدنه صورت حساب</div>
            <div class="flex flex-row flex-no-wrap justify-between">
                <div @click="bodyForm='manual'" :class="[bodyForm==='manual'?'bg-blue ':'bg-grey ']"
                     class="text-white px-2 py-1 cursor-pointer rounded  m-2"> ایجاد دستی
                </div>
                <div @click="bodyForm='excel'" :class="[bodyForm==='excel'?'bg-blue ':'bg-grey ']"
                     class="text-white px-2 py-1 cursor-pointer rounded  m-2">افزودن از طریق فایل اکسل
                </div>
            </div>
            <div class="border rounded p-2 mb-2 mx-2" v-if="bodyForm==='manual'">

                <div class="md:flex md:items-center mb-6 " dir="rtl">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'کالا/خدمت' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">

                        <select class="multiselect__input w-full p-2 rhc-form-control "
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

                <div class="md:flex md:items-center mb-6" dir="rtl" v-if="headerDataResult.Inp==='4'">

                    <div class="md:w-1/4">
                        <label class="block text-grey-dark md:text-right mb-1 md:mb-0 pr-4">
                            {{ 'شناسه یکتای ثبت قرارداد حق العمل کاری' }} :
                        </label>
                    </div>
                    <div class="md:w-2/3">
                        <input type="number" name="Bsrn" class="multiselect__input w-full p-2 rhc-form-control "
                               :class="[notNullCheckCond === true ? (Bsrn===null?'border border-red rounded':''):'']"
                               v-model="Bsrn">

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

                        <select class="multiselect__input w-full p-2 rhc-form-control "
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
                               v-model="Dis">

                    </div>
                </div>


            </div>
            <div class="border rounded p-2 mb-2 mx-2" v-else>
                <div class="mb-3 block">برای دریافت نمونه فایل اکسل بدنه
                    <a class="inline" :href="simple_xlsx_url">اینجا</a>
                    کلیک کنید
                </div>
                <div v-if="invoiceDataResult.id!==undefined && invoiceDataResult.id!==null">
                    <i-uploader
                        :key="uploaderKey"
                        :form="form"
                        :form_data="form_data"
                        name="excel_file"
                        title="فایل اکسل"
                        :action="store_excel_uri+invoiceDataResult.id"
                    ></i-uploader>
                </div>
            </div>
            <div class="mt-10 mb-2 text-center">
             <span v-if="bodyForm==='manual'" @click="addBody()"
                   class="p-2 border border-blue rounded text-blue w-fit hover:bg-blue  hover:text-white cursor-pointer">
                 +افزودن
             </span>

                <span v-else @click="importBody()"
                      class="p-2 border border-blue rounded text-blue w-fit hover:bg-blue  hover:text-white cursor-pointer">
                 +آپلود
             </span>
            </div>
        </div>
        <div class="mt-16" v-if="setInvoice">
            <invoice-portal-payments :invoice="invoiceDataResult"></invoice-portal-payments>
        </div>

        <div class="     mb-2 w-1/6 mx-auto mt-8" v-if="setBodyInvoice && (bodyDataResult.length > 0)">

            <div class="text-center text-white rounded  bg-green cursor-pointer  hover:bg-green-dark   p-2 "
                 @click="submitInvoice">ثبت نهایی
                فاکتور
            </div>


        </div>

        <div class="mb-2 w-1/6 mx-auto mt-8 ">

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
import {Form} from "../../form";

export default {

    props: [
        'moadianuserlist',
        'intylist',
        'ftlist',
        'patternlist',
        'subjectlist',
        'customerlist',
        'settlementmethodlist',
        'productportallist',
        'vralist',
        'simple_xlsx_url',
    ],
    data() {


        return {
            body: 1,
            serial_number: null,
            moadian_user_id: null,
            inty: null,
            pattern: null,
            subject: null,
            customer: null,
            settlementmethod: null,
            Irtaxid: null,
            Indatim: null,
            Tax17: null,
            Bbc: null,
            Cap: null,
            Insp: null,
            Sbc: null,
            Crn: null,
            Ft: null,


            productportal: null,
            Am: null,
            Fee: null,
            Dis: null,
            hasDis: false,
            Vra: null,
            Bsrn: null,

            store_url: '/invoice_portals/invoice_portals',

            store_excel_uri: '/invoice_portals/invoice_portals/importExcelBody/',

            notNullCheckCond: false,

            setHeaderInvoice: false,
            headerDataResult: {},
            setBodyInvoice: false,
            bodyDataResult: {},
            setInvoice: false,
            invoiceDataResult: {},
            icon: {
                delete: `
          <svg class="fill-current w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1100 1300" ><path d="M400 0h300q41 0 70.5 29.5T800 100v100h275q10 0 17.5 7.5t7.5 17.5v75H0v-75q0-10 7.5-17.5T25 200h275V100q0-41 29.5-70.5T400 0zm0 100v100h300V100H400zm600 300v800q0 41-29.5 70.5T900 1300H200q-41 0-70.5-29.5T100 1200V400h900zM200 500v700h100V500H200zm200 0v700h100V500H400zm200 0v700h100V500H600zm200 0v700h100V500H800z"></path></svg>
          `
            },
            seller: null,
            errors: {},
            bodyForm: 'manual',
            excelFile: null,

            form_data: {},
            form: new Form(this.form_data),
            uploaderKey: 0,
        }
    },
    mounted() {

        if (localStorage.getItem('invoice_portal_id' + window.App.userId) !== null) {


            this.startRefresher()

        }

    },

    methods: {
        sleep(milliseconds) {
            return new Promise((resolve) => setTimeout(resolve, milliseconds));
        },

        async startRefresher() {

            while (true) {


                this.getHeaderInvoice(localStorage.getItem('invoice_portal_id' + window.App.userId))

                this.getBodyInvoice(localStorage.getItem('invoice_portal_id' + window.App.userId))


                this.getInvoice(localStorage.getItem('invoice_portal_id' + window.App.userId))
                await this.sleep(5000);
            }
        },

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
            axios.get(this.store_url + '/showInvoiceBodies/' + id).then(function (response) {

                this.setBodyInvoice = true
                this.bodyDataResult = response.data
            }.bind(this)).catch(function (res) {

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
            this.notNullCheckCond = true
            var headerDatalist = [
                this.inty,
                this.subject,
                this.pattern,
                this.Indatim,
                this.customer,
                this.settlementmethod,
                this.serial_number,
            ]
            if (!this.subject !== null && this.subject !== 1) {

                headerDatalist.push(this.Irtaxid);
            }

            if (this.notNullCheck(headerDatalist)) {

                this.notNullCheckCond = false
                var data = {
                    'invoice_header': true,
                    'moadian_user_id': this.moadian_user_id,
                    'serial_number': this.serial_number,
                    'Irtaxid': this.Irtaxid,
                    'inty': this.inty,
                    'pattern': this.pattern,
                    'subject': this.subject,
                    'indatim': this.Indatim,
                    'customer_id': this.customer,
                    'settlementmethod': this.settlementmethod,
                    'Tax17': this.Tax17,
                    'Bbc': this.Bbc,
                    'Cap': this.Cap,
                    'Insp': this.Insp,
                    'Sbc': this.Sbc,
                    'Crn': this.Crn,
                    'Ft': this.Ft,

                };

                axios.post(this.store_url, data).then(response => {
                    console.log('response')
                    this.setHeaderInvoice = true
                    this.headerDataResult = response.data


                    localStorage.setItem('invoice_portal_id' + window.App.userId, response.data.invoice_portal_id);

                    if (this.headerDataResult.invoice_portal.moadian_user.name != undefined && this.headerDataResult.invoice_portal.moadian_user.name != null) {
                        this.seller = this.headerDataResult.invoice_portal.moadian_user.name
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
        },
        addBody() {
            this.notNullCheckCond = true
            var bodyDatalist = [
                this.productportal,
                this.Am,
                this.Fee,
                this.Vra,
            ];

            if (this.headerDataResult.Inp==='4') {
                bodyDatalist.push(this.Bsrn)
            }

            if (this.notNullCheck(bodyDatalist)) {
                this.notNullCheckCond = false

                var data = {
                    'invoice_body': true,
                    'invoice_portal_id': this.headerDataResult.invoice_portal_id,
                    'productportal': this.productportal,
                    'Am': this.Am,
                    'Fee': this.Fee,
                    'Dis': this.Dis,
                    'hasDis': this.hasDis,
                    'Vra': this.Vra,
                    'Inp': this.headerDataResult.Inp,
                };
                if (this.headerDataResult.Inp==='4') {

                    data.Bsrn = this.Bsrn
                }
                axios.post(this.store_url, data).then(response => {

                    this.setBodyInvoice = true


                    this.productportal = null;
                    this.Am = null;
                    this.Fee = null;
                    this.Vra = null;
                    this.Dis = null;
                    this.hasDis = false;
                    this.Bsrn = null;

                    flash('با موفقیت اضافه شد', 'success')
                    this.getBodyInvoice(localStorage.getItem('invoice_portal_id' + window.App.userId))
                    this.getInvoice(localStorage.getItem('invoice_portal_id' + window.App.userId))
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

        importBody() {

            if (this.invoiceDataResult.id !== undefined && this.invoiceDataResult.id !== null) {
                this.form = new Form(this.form_data)
                this.form.post(this.store_excel_uri + this.invoiceDataResult.id)
                    .then(function (response) {
                        console.log(response.result)
                        this.form = new Form({})
                        this.uploaderKey += 1

                        this.setBodyInvoice = true
                        flash('با موفقیت اضافه شد', 'success')
                        this.getBodyInvoice(localStorage.getItem('invoice_portal_id' + window.App.userId))
                        this.getInvoice(localStorage.getItem('invoice_portal_id' + window.App.userId))

                    }.bind(this))
                    .catch(function (error) {
                        console.log('error')
                    }.bind(this));
            }
        },
        removeBody(id) {
            axios.delete(this.store_url + '/deleteBody/' + id)
                .then(response => {

                    flash('با موفقیت حذف شد', 'success')
                    this.getBodyInvoice(localStorage.getItem('invoice_portal_id' + window.App.userId))
                    this.getInvoice(localStorage.getItem('invoice_portal_id' + window.App.userId))

                }).catch((error) => {

                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors;

                    setTimeout(() => {
                        this.errors = {};
                    }, 5000);
                }
            });
        },
        submitInvoice() {

            if (localStorage.getItem('invoice_portal_id' + window.App.userId) !== null) {

                axios.get(this.store_url + '/submitInvoice/' + localStorage.getItem('invoice_portal_id' + window.App.userId)).then(function (response) {

                    flash('فاکتور با موفقیت ثبت شد', 'success')

                    localStorage.removeItem('invoice_portal_id' + window.App.userId)

                    window.location.href = this.store_url
                }.bind(this))
            }
        },
        resetInvoice() {

            if (localStorage.getItem('invoice_portal_id' + window.App.userId) !== null) {

                axios.delete(this.store_url + '/' + localStorage.getItem('invoice_portal_id' + window.App.userId)).then(function (response) {

                    flash('فاکتور با موفقیت حذف شد', 'success')

                    localStorage.removeItem('invoice_portal_id' + window.App.userId)

                    window.location.href = this.store_url
                }.bind(this))
            }
        },
    },


}
</script>

