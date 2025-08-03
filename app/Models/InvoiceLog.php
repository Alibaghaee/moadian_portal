<?php

namespace App\Models;

use App\Models\General\InvoicePortal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'status',
        'data',
        'invoice_portal_id',
    ];

    protected $casts = [
        'data' => 'array'
    ];

    public function scopePending(Builder $builder)
    {
        return $builder->where('status', 'pending');
    }

    public function changeToSuccess()
    {
        $this->update(['status' => 'success']);
    }

    public function changeToFailed()
    {
        $this->update(['status' => 'failed']);
    }

    public function changeToPending()
    {
        $this->update(['status' => 'pending']);
    }

    public function invoice()
    {

        return $this->belongsTo(InvoicePortal::class, 'invoice_portal_id');
    }
}
