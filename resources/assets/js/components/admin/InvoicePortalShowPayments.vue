<template>

    <div class="border rounded p-2 mb-2 w-full " v-if="paymentsCond">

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


                    </tr>

                    <tr v-for="payment in payments">
                        <td>{{ payment.Iinn }}</td>
                        <td>{{ payment.Acn }}</td>
                        <td>{{ payment.Trmn }}</td>
                        <td>{{ payment.Trn }}</td>
                        <td>{{ payment.Pcn }}</td>
                        <td>{{ payment.Pid }}</td>
                        <td>{{ payment.pdt_fa }}</td>


                    </tr>
                </table>


            </div>
        </div>

    </div>

</template>


<script>
export default {

    props: [
        'payments',
    ],
    data() {


        return {
            paymentsCond: false
        }
    },
    created() {

        if (this.payments !== undefined && this.payments !== null && this.payments.length > 0) {

            this.paymentsCond = true
        }
    }

}

</script>

