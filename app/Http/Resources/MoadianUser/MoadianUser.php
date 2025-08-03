<?php

namespace App\Http\Resources\MoadianUser;

use Illuminate\Http\Resources\Json\JsonResource;

class MoadianUser extends JsonResource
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
            'status'         => $this->status,
            'status_fa'         => $this->status_fa,
            'name'         => $this->name,
            'username'         => $this->username,
            'tax_id'         => $this->tax_id,
            'public_key'         => $this->public_key,
            'private_key'         => $this->private_key,

            'test_uri'         => $this->test_uri,
            //
            'edit_uri'   => $this->edit_uri,
            'delete_uri' => $this->delete_uri,
        ];
    }
}
