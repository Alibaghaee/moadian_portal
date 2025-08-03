<template>
    <filter-form-component :errors="errors" excel_export_endpoint="/invoice_portals/invoice_portals/export">
        <template slot="controls" slot-scope="{ form_errors, form_data }">

            <i-text-filter :form_errors="form_errors" :form_data="form_data" name="serial_number"
                           title="شماره فاکتور"></i-text-filter>
            <i-text-filter :form_errors="form_errors" :form_data="form_data" name="customer_name"
                           title="نام خریدار"></i-text-filter>

            <i-text-filter :form_errors="form_errors" :form_data="form_data" name="moadian_user_name"
                           title="نام فروشنده"></i-text-filter>
            <i-date-filter :form_errors="form_errors" :form_data="form_data" name="indatim"
                           title="تاریخ صدور"></i-date-filter>
            <i-date-filter :form_errors="form_errors" :form_data="form_data" name="created_at"
                           title="تاریخ ثبت"></i-date-filter>

            <i-multiselect-filter
                :form_errors="form_errors"
                :form_data="form_data"
                name="type"
                title="نوع"
                :options="getOptions('typeList')"
            ></i-multiselect-filter>

            <i-multiselect-filter
                :form_errors="form_errors"
                :form_data="form_data"
                name="status"
                title="وضعیت"
                :options="getOptions('statusList')"
            ></i-multiselect-filter>

        </template>
    </filter-form-component>
</template>

<script>
import FilterBarMixin from './../../mixins/FilterBarMixin'

export default {
    mixins: [FilterBarMixin],
}

</script>
