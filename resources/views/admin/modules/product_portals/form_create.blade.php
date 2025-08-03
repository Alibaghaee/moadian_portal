<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="Sstid"
    title="شناسه كالا/خدمت"
></i-text>

<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="Sstt"
    title="شرح كالا/خدمت"
></i-text>



<i-multiselect
    :form="form"
    :form_data="form_data"
    name="Mu"
    title="واحد اندازه گیری"
    :options="{{get_option_from_array($muList)}}"
></i-multiselect>
