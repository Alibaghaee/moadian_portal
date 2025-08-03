<script>

import GlobalVueTableMixin from './../../mixins/GlobalVueTableMixin'
import FieldDefs from './FieldDefs'
import FilterBar from './FilterBar'

Vue.component('invoice-portal-custom-actions', require('./CustomActions'))
Vue.component('invoice-portal-sender-actions', require('./SenderActions'))
Vue.component('invoice-portal-detail', require('./DetailRow'))

export default {
    mixins: [GlobalVueTableMixin],

    template: require('./../../global_templates/table.html'),

    components: {
        'filter-bar': FilterBar,
    },

    data() {
        return {
            field_defs: FieldDefs,
            apiUri: '/invoice_portals/invoice_portals',
            detailComponentName: 'invoice-portal-detail',
            sortOrder: [
                {
                    sortField: 'id',
                    direction: 'desc'
                }
            ],
        }
    },
    mounted() {
        this.startRefresher()
    },
    methods: {

        sleep(milliseconds) {
            return new Promise((resolve) => setTimeout(resolve, milliseconds));
        },

        async startRefresher() {

            while (true) {

                await this.sleep(10000);
                this.$events.fire('reload')
            }
        },
    }

}

</script>
