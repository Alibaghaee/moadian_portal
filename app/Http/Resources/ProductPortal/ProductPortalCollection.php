<?php

namespace App\Http\Resources\ProductPortal;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductPortalCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return parent::toArray($request);
    }
}
