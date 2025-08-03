<?php

namespace App\Http\Resources\CustomerPortal;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerPortal extends JsonResource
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
            'name'         => $this->name,
            'Tob'         => $this->Tob,
            'tob_fa'         => $this->tob_fa,
            'Bid'         => $this->Bid,
            'Tinb'         => $this->Tinb,
            'Bpc'         => $this->Bpc,
            //
            'edit_uri'   => $this->edit_uri,
            'delete_uri' => $this->delete_uri,
        ];
    }
}
