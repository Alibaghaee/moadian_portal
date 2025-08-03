<template>
    <div class="flex justify-center -mx-1">
        <div class="flex flex-col">

            <div v-if="rowData.status==='sent'" class="mb-2  ">


                <a v-if="((rowData.type !== 'ebtal' ) && (rowData.eslah_id == null && rowData.ebtal_id == null && rowData.sales_return_id == null)) && (!rowData.status_has_pending_for_complete)   "

                   class="rhc-btn rhc-action-btn  text-white bg-red text-xs  py-1"
                   :href="rowData.ebtal_show_uri"
                >ابطال</a>

                <a v-if="(rowData.type !== 'ebtal' && ((rowData.eslah_id == null && rowData.ebtal_id == null && rowData.sales_return_id == null) || rowData.has_pending_eslah ))&& (!rowData.status_has_pending_for_complete)  "

                   class="rhc-btn rhc-action-btn  text-black bg-yellow text-xs  py-1"
                   :href="rowData.eslah_show_uri"
                >اصلاح</a>

                <a v-if="(rowData.type !== 'ebtal' && ((rowData.eslah_id == null && rowData.ebtal_id == null && rowData.sales_return_id == null) || rowData.has_pending_eslah ))&& (!rowData.status_has_pending_for_complete)  "

                   class="rhc-btn rhc-action-btn  text-black bg-orange text-xs  py-1 "
                   :href="rowData.sales_return_show_uri"
                >برگشت</a>

            </div>
            <div>

                <a class="rhc-btn rhc-action-btn  text-white  text-xs py-1"
                   :href="rowData.show_uri"
                >نمایش</a>

                <a class="rhc-btn rhc-action-btn  text-white bg-teal text-xs py-1"

                   :href="rowData.show_parent_uri"
                   v-if="rowData.parent_id!==null"
                > فاکتور مرجع</a>

                <a v-if="rowData.status_has_pending_for_complete||(rowData.status==='failed'||rowData.status==='stack')"

                   class="rhc-btn rhc-action-btn  text-white bg-red text-xs py-1"
                   @click="itemAction('delete')"

                >حذف</a>
            </div>
        </div>

    </div>
</template>

<script>
import CustomActionsMixin from './../../mixins/CustomActionsMixin'

export default {
    mixins: [CustomActionsMixin]
}
</script>
