<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="name"
    title="نام"
    value="{{ $model->name }}"
></i-text>

<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="username"
    title="نام کاربری"
    value="{{ $model->username }}"
></i-text>


<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="tax_id"
    title="شناسه ملی"
    value="{{ $model->tax_id }}"
></i-text>


<i-multiselect
    :form="form"
    :form_data="form_data"
    name="status"
    title="وضعیت"
    :options="{{ get_option_from_array($statusList) }}"
    :value="{{ get_selected_option_from_array($statusList, $model->status) }}"
></i-multiselect>

<i-textarea
    :form="form"
    :form_data="form_data"
    name="public_key"
    title="کلید عمومی"
    value="{{ $model->public_key }}"
></i-textarea>



<i-uploader
    :form="form"
    :form_data="form_data"
    name="private_key"
    title="کلید خصوصی"
    action="{{ $model->store_uri }}"
    value="{{ $model->private_key }}"
></i-uploader>
