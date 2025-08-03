<?php

namespace App\Traits\Models;

use App\Models\General\Admin;

trait HasAdmin
{


    /**
     * Define an inverse one-to-many relationship to Admin.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }




}
