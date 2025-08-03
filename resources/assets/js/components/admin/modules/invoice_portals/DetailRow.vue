<template>
    <div @click="onClick" class="flex flex-col">

        <div v-if="(rowData.status === 'failed')&& rowData.invoice_logs !== null">

            <div class="p-1 text-red text-lg bold" v-if="rowData.invoice_logs.data.data.error.length>0">خطا
                ها
            </div>
            <div v-for="error in rowData.invoice_logs.data.data.error">
                <div class="p-1 text-red">{{ error.code }} :</div>
                <div class="p-1 text-red">{{ error.message }}</div>
            </div>


            <div class="p-1 text-teal-dark text-lg bold" v-if="rowData.invoice_logs.data.data.warning.length>0">هشدار
                ها
            </div>
            <div v-for="warning in rowData.invoice_logs.data.data.warning">
                <div class="p-1 text-teal-dark">{{ warning.code }} :</div>
                <div class="p-1 text-teal-dark">{{ warning.message }}</div>
            </div>

        </div>
    </div>
</template>

<script>
export default {
    props: {
        rowData: {
            type: Object,
            required: true
        },
        rowIndex: {
            type: Number
        }
    },
    methods: {
        onClick(event) {
            console.log('my-detail-row: on-click', event.target)
        },
    },
}
</script>
