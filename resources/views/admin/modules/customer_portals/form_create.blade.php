<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="name"
    title="نام"
></i-text>



<i-multiselect
    :form="form"
    :form_data="form_data"
    name="Tob"
    title="نوع شخص خریدار"
    :options="{{json_encode($tobList)}}"
></i-multiselect>


<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="Bid"
    title="شماره/شناسه ملی/شناسه مشاركت مدنی/كد فراگیر خریدار"
></i-text>

<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="Tinb"
    title="شماره اقتصادی خریدار"
></i-text>


<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="Bpc"
    title="كد پستی خریدار"
></i-text>
