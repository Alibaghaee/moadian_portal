<?php

namespace App\Models;

use App\Models\General\InvoicePortal;
use App\Traits\Model\HasInvoice;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Morilog\Jalali\Jalalian;

class InvoiceHeader extends Model
{
    use HasFactory, HasInvoice;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'Taxid',
        'Indati2m',
        'Indatim',
        'Inty',
        'Ft',
        'Inno',
        'Irtaxid',
        'Scln',
        'Setm',
        'Tins',
        'Cap',
        'Bid',
        'Insp',
        'Tvop',
        'Bpc',
        'Tax17',
        'Inp',
        'Scc',
        'Ins',
        'Billid',
        'Tprdis',
        'Tdis',
        'Tadis',
        'Tvam',
        'Todam',
        'Tbill',
        'Tob',
        'Tinb',
        'Sbc',
        'Bbc',
        'Bpn',
        'Crn',
        'dpvb',
        'invoice_portal_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'Indati2m' => 'datetime',
        'Indatim' => 'datetime',
    ];

    protected $appends = [
        'indati2m_fa',
        'indatim_fa',
        'tob_fa',
        'inty_fa',
        'ins_fa',
        'inp_fa',
        'setm_fa',
        'insp_be',
        'cap_be',
    ];


    public static $patternList = [
        ['id' => 1, 'name' => 'فروش کالا/خدمات*'],
        ['id' => 2, 'name' => 'فروش ارزی'],
        ['id' => 3, 'name' => 'فروش طلا و جواهر'],
        ['id' => 4, 'name' => 'قرارداد پیمانکاری'],
    ];
    public static $subjectList = [
        ['id' => 1, 'name' => 'اصلی فروش*'],
        ['id' => 2, 'name' => 'اصلاحی'],
        ['id' => 3, 'name' => 'ابطالی'],
        ['id' => 4, 'name' => 'برگشت از فروش'],
    ];

    public function setTaxId(string $taxId)
    {

        $this->update([
            'Taxid' => $taxId
        ]);
    }

    public function getInsFaAttribute()
    {
        return collect(self::$subjectList)
            ->where('id', $this->getAttribute('Ins'))
            ->first()['name'];
    }

    public function getInpFaAttribute()
    {
        return collect(self::$patternList)
            ->where('id', $this->getAttribute('Inp'))
            ->first()['name'];
    }


    public static $tobList = [
        ['id' => 1, 'name' => 'حقیقی'],
        ['id' => 2, 'name' => 'حقوقی'],
        ['id' => 3, 'name' => ' مشاركت مدنی'],
        ['id' => 4, 'name' => 'اتباع غیر ایرانی'],
        ['id' => 5, 'name' => 'مصرف كننده نهایی'],
    ];


    public function getTobFaAttribute()
    {
        return collect(self::$tobList)
            ->where('id', $this->getAttribute('Tob'))
            ->first()['name'];
    }

    public static $ftList = [
        ['id' => 1, 'name' => 'داخلی'],
        ['id' => 2, 'name' => 'خارجی'],
    ];


    public static $setmList = [
        ['id' => 1, 'name' => 'نقدی'],
        ['id' => 2, 'name' => 'نسیه'],
        ['id' => 3, 'name' => 'نقدی/نسیه'],
    ];

    public function getSetmFaAttribute()
    {
        return optional(collect(self::$setmList)
            ->where('id', $this->getAttribute('Setm'))
            ->first())['name'];
    }


    public static $dpvbList = [
        ['id' => 1, 'name' => 'عدم پرداخت'],
        ['id' => 2, 'name' => 'پرداخت'],
    ];


    public static $intyList = [
        ['id' => 1, 'name' => 'نوع اول'],
        ['id' => 2, 'name' => 'نوع دوم'],
        ['id' => 3, 'name' => 'نوع سوم'],
    ];

    public function getCapBeAttribute()
    {


        return number_format($this->Cap ?? 0, 3, '.', ',');

    }

    public function getInspBeAttribute()
    {


        return  number_format($this->Insp ?? 0, 3, '.', ',');

    }

    public function getIntyFaAttribute()
    {
        return collect(self::$intyList)
            ->where('id', $this->getAttribute('Inty'))
            ->first()['name'];
    }


    public function getIndati2mFaAttribute()
    {
        return Jalalian::fromCarbon($this->Indati2m)->format('Y/m/d H:i:s');
    }

    public function getIndatimFaAttribute()
    {
        return Jalalian::fromCarbon($this->Indati2m)->format('Y/m/d H:i:s');
    }

    /**
     * Define an inverse one-to-one or many relationship to InvoicePortal.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function invoicePortal()
    {
        return $this->belongsTo(InvoicePortal::class);
    }
}
