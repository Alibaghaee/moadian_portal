<?php

namespace App\Http\Resources\ProductPortal;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductPortal extends JsonResource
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
            'Sstt'         => $this->Sstt,
            'Sstid'         => $this->Sstid,
            'Mu'         => $this->Mu,
            'mu_fa'         => $this->mu_fa,
            //
            'edit_uri'   => $this->edit_uri,
            'delete_uri' => $this->delete_uri,
        ];
    }
}
