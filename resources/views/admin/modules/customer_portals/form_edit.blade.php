<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="name"
    title="نام"
    value="{{$model->name}}"
></i-text>



<i-multiselect
    :form="form"
    :form_data="form_data"
    name="Tob"
    title="نوع شخص خریدار"
    :options="{{ get_option_from_array($tobList) }}"
    :value="{{ get_selected_option_from_array($tobList,$model->Tob )  }}"

></i-multiselect>


<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="Bid"
    title="شماره/شناسه ملی/شناسه مشاركت مدنی/كد فراگیر خریدار"
    value="{{$model->Bid}}"
></i-text>

<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="Tinb"
    title="شماره اقتصادی خریدار"
    value="{{$model->Tinb}}"
></i-text>


<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="Bpc"
    title="كد پستی خریدار"
    value="{{$model->Bpc}}"
></i-text>
