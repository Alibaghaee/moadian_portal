<template>
    <div class="flex justify-center -mx-1">

        <div v-if="rowData.is_stack">
            <a class="rhc-btn rhc-action-btn text-center bg-green "
               @click="itemAction('sendMoadian')"
               v-html="icons.send"
            ></a>

        </div>
        <div v-if="rowData.is_sending"
             class="  h-12 w-12  py-1"
             v-html="icons.loading3"
        ></div>

        <div v-if="rowData.is_sent"
             class="   text-xs    py-1 text-green">
            <span>{{ rowData.tax_id }}</span>
        </div>
    </div>
</template>

<script>
import CustomActionsMixin from './../../mixins/CustomActionsMixin'

export default {
    mixins: [CustomActionsMixin],
}
</script>
