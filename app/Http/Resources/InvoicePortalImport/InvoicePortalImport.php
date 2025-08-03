<?php

namespace App\Http\Resources\InvoicePortalImport;

use Illuminate\Http\Resources\Json\JsonResource;

class InvoicePortalImport extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            //
            'edit_uri'   => $this->edit_uri,
            'delete_uri' => $this->delete_uri,
        ];
    }
}
