<?php

namespace App\Models;

use App\Models\General\InvoicePortal;
use App\Models\General\ProductPortal;
use App\Traits\Model\HasInvoice;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceBody extends Model
{
    use HasFactory, HasInvoice;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [

        'Sstid',
        'Sstt',
        'Mu',
        'Am',
        'Fee',
        'Cfee',
        'Cut',
        'Exr',
        'Prdis',
        'Dis',
        'Adis',
        'Vra',
        'Vam',
        'Odt',
        'Odr',
        'Odam',
        'Olt',
        'Olr',
        'Olam',
        'Consfee',
        'Spro',
        'Bros',
        'Tcpbs',
        'Cop',
        'Bsrn',
        'Vop',
        'Tsstam',
        'invoice_portal_id',
        'product_portal_id',
    ];
    protected $casts = [
        'Fee' => 'float',
        'Prdis' => 'float',
        'Dis' => 'float',
        'Adis' => 'float',
        'Vam' => 'float',
        'Tsstam' => 'float',
        'Vra' => 'integer',
        'Am' => 'integer',
    ];
    protected $appends = [
        'mu_fa',
        'fee_be',
        'res_fee_be',
        'tsstam_be',
        'dis_be',
        'adis_be',
        'vam_be',
    ];


    protected static function boot()
    {
        parent::boot();

        static::creating(function (InvoiceBody $invoiceBody) {

            $resFee = floor(($invoiceBody->Fee) * ($invoiceBody->Am));
            $adis = floor(($resFee - $invoiceBody->Dis) ?? 0);
            $vam = floor(($adis * (($invoiceBody->Vra) / 100)));

            $invoiceBody->setAttribute('Prdis', ($resFee ?? '0'));
            $invoiceBody->setAttribute('Adis', ($adis ?? '0'));
            $invoiceBody->setAttribute('Vam', $vam);
            $invoiceBody->setAttribute('Tsstam', floor($adis + $vam));
        });

        static::updating(function (InvoiceBody $invoiceBody) {

            $resFee = floor(($invoiceBody->Fee) * ($invoiceBody->Am));
            $adis = floor(($resFee - $invoiceBody->Dis) ?? 0);
            $vam = floor(($adis * (($invoiceBody->Vra) / 100)));

            $invoiceBody->setAttribute('Prdis', ($resFee ?? '0'));
            $invoiceBody->setAttribute('Adis', ($adis ?? '0'));
            $invoiceBody->setAttribute('Vam', $vam);
            $invoiceBody->setAttribute('Tsstam', floor($adis + $vam));
        });
    }


    public static $muList = [
        ['id' => '1627', 'name' => 'عدد'],

    ];


    public function getMuFaAttribute()
    {

        return optional(collect(self::$muList)
            ->where('id', $this->getAttribute('Mu'))
            ->first())['name'];
    }

    public function getFeeBeAttribute()
    {


        return number_format($this->Fee ?? 0, 3, '.', ',');

    }

    public function getResFeeBeAttribute()
    {


        return number_format($this->res_fee ?? 0, 3, '.', ',');

    }


    public function getResFeeAttribute()
    {

        return floor((float)($this->Fee ?? 0) * ($this->Am ?? 0) ?? 0);
    }

    public function getTsstamBeAttribute()
    {


        return number_format($this->Tsstam ?? 0, 3, '.', ',');

    }

    public function getDisBeAttribute()
    {


        return number_format($this->Dis ?? 0, 3, '.', ',');

    }

    public function getAdisBeAttribute()
    {


        return number_format($this->Adis ?? 0, 3, '.', ',');

    }

    public function getVamBeAttribute()
    {

        return number_format($this->Vam ?? 0, 3, '.', ',');
    }

    /**
     * Define an inverse one-to-one or many relationship ProductPortal.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function productPortal()
    {
        return $this->belongsTo(ProductPortal::class);
    }

    /**
     * Define an inverse one-to-one or many relationship InvoicePortal.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function invoicePortal()
    {
        return $this->belongsTo(InvoicePortal::class);
    }
}
