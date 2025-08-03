<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="name"
    title="نام"
></i-text>

<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="username"
    title="نام کاربری"
></i-text>


<i-text
    type="text"
    :form="form"
    :form_data="form_data"
    name="tax_id"
    title="شناسه ملی"
></i-text>


<i-multiselect
    :form="form"
    :form_data="form_data"
    name="status"
    title="وضعیت"
    :options="{{ get_option_from_array($statusList) }}"
></i-multiselect>

<i-textarea
    :form="form"
    :form_data="form_data"
    name="public_key"
    title="کلید عمومی"
></i-textarea>



<i-uploader
    :form="form"
    :form_data="form_data"
    name="private_key"
    title="کلید خصوصی"
    action="{{ $model->store_uri }}"
></i-uploader>
