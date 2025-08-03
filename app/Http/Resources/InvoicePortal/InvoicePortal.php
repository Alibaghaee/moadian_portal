<?php

namespace App\Http\Resources\InvoicePortal;

use Illuminate\Http\Resources\Json\JsonResource;

class InvoicePortal extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {

        return [
            'id' => $this->id,
            'serial_number' => $this->serial_number,
            'status' => $this->status,
            'status_fa' => $this->status_fa,
            'status_list' => $this->status_list,
            'eslah_id' => $this->eslah_id,
            'sales_return_id' => $this->sales_return_id,
            'ebtal_id' => $this->ebtal_id,

            'type' => $this->type,
            'type_fa' => $this->type_fa,
            'type_list' => $this->type_list,
            'moadian_user_name' => $this->whenLoaded('moadianUser', fn() => $this->moadian_user_name),
            'tax_id' => $this->whenLoaded('header', fn() => $this->tax_id),

            'customer_name' => $this->customer_name,
            'total_tsstam' => $this->total_tsstam_be,
            'indatim_fa' => $this->indatim_fa,
            'message' => $this->message,
            'created_at_fa' => $this->created_at_fa,
            'invoice_logs' => $this->whenLoaded('invoiceLogs', fn() => $this->invoiceLogs->sortByDesc('created_at')?->first()),
            'status_has_pending_for_eslah' => $this->status_has_pending_for_eslah,
            'status_has_pending_for_sales_return' => $this->status_has_pending_for_sales_return,
            'status_has_pending_for_main' => $this->status_has_pending_for_main,
            'is_pending' => $this->is_pending,
            'is_sending' => $this->is_sending,
            'is_stack' => $this->is_stack,
            'is_sent' => $this->is_sent,

            'parent_id' => $this->parent_id ?? $this->header?->Irtaxid,
            'status_has_pending_for_complete' => $this->status_has_pending_for_complete,
            'has_pending_eslah' => $this->has_pending_eslah,
            'has_pending_sales_return' => $this->has_pending_sales_return,
            'ebtal_show_uri' => $this->ebtal_show_uri,
            'eslah_show_uri' => $this->eslah_show_uri,
            'sales_return_show_uri' => $this->sales_return_show_uri,
            'ebtal_uri' => $this->ebtal_uri,
            'show_parent_uri' => $this->show_parent_uri,
            //
            'edit_uri' => $this->edit_uri,
            'delete_uri' => $this->delete_uri,
            'show_uri' => $this->show_uri,
            'send_moadian_uri' => $this->send_moadian_uri,
        ];
    }
}
