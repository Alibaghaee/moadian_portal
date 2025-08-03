<?php

namespace App\Models\General;

use App\Filters\Filterable;
use App\Models\InvoiceBody;
use App\Models\InvoiceHeader;
use App\Models\InvoiceLog;
use App\Models\InvoicePayment;
use App\Models\Scopes\SelfAdminScope;
use App\Service\Base\ApiServiceFactory;
use App\Traits\Models\HasAdmin;
use App\Traits\Models\Uri;
use App\Traits\Models\View;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Morilog\Jalali\Jalalian;


#[ScopedBy([SelfAdminScope::class])]
class InvoicePortal extends Model
{
    use Uri, View, Filterable, HasAdmin;

    protected $route_name = 'invoice_portals';

    protected $guarded = [];
    protected $appends = [
        'index_uri',
        'item_create_uri',
        'total_res_fee',
        'total_adis',
        'total_dis',
        'total_vam',
        'total_tsstam',

        'total_res_fee_be',
        'total_adis_be',
        'total_dis_be',
        'total_vam_be',
        'total_tsstam_be',
        'ebtal_uri',
        'message'
    ];


    public static $statusList = [
        ['id' => 'pending_for_main', 'name' => 'درانتظار تکمیل اصلی', 'class' => 'text-center bg-grey text-white'],
        ['id' => 'pending_for_sales_return', 'name' => 'درانتظار تکمیل برگشت از فروش', 'class' => 'text-center bg-grey text-white'],
        ['id' => 'pending_for_eslah', 'name' => 'درانتظار تکمیل اصلاح', 'class' => 'text-center bg-grey text-white'],
        ['id' => 'pending_for_ebtal', 'name' => 'درانتظار تکمیل ابطال', 'class' => 'text-center bg-grey text-white'],
        ['id' => 'stack', 'name' => 'آماده ارسال', 'class' => 'text-center bg-grey-lightest text-green'],
        ['id' => 'pending', 'name' => 'درانتظار ارسال', 'class' => 'text-center bg-grey text-white'],
        ['id' => 'completed', 'name' => 'تکمیل شده', 'class' => 'text-center bg-blue text-white'],
        ['id' => 'sent', 'name' => 'ارسال شده', 'class' => 'text-center bg-green text-white'],
        ['id' => 'failed', 'name' => 'ناموفق', 'class' => 'text-center bg-red text-white'],
        ['id' => 'preprocessing', 'name' => 'پیش پردازش', 'class' => 'text-center bg-yellow text-black'],
        ['id' => 'processing', 'name' => 'درحال پردازش', 'class' => 'text-center bg-orange text-white'],
        ['id' => 'pending_processing', 'name' => 'درانتظار پردازش', 'class' => 'text-center bg-teal text-white'],
    ];
    public static $typeList = [
        ['id' => 'main', 'name' => 'اصلی', 'class' => 'text-center bg-blue text-white'],
        ['id' => 'eslah', 'name' => 'اصلاحی', 'class' => 'text-center bg-yellow text-black'],
        ['id' => 'ebtal', 'name' => 'ابطالی', 'class' => 'text-center bg-purple  text-white'],
        ['id' => 'sales_return', 'name' => 'برگشتی', 'class' => 'text-center bg-orange text-white'],
    ];

    public static function findSubjectFromId(int $subject)
    {

        return optional(collect(self::$subjectEnList)
            ->where('id', $subject)
            ->first())['name'];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (InvoicePortal $invoicePortal) {
            $invoicePortal->setAttribute('admin_id', auth('admin')->id());
        });

        static::deleting(function (InvoicePortal $invoicePortal) {

            $invoicePortal->header?->delete();
            $invoicePortal->bodies?->each?->delete();
            $invoicePortal->payments?->each?->delete();

            $invoicePortal->parentEbtal?->update(['ebtal_id' => null]);
            $invoicePortal->parentEslah?->update(['eslah_id' => null]);
            $invoicePortal->parentSalesReturn?->update(['sales_return_id' => null]);
        });
    }

    public function manualErjaeiCreated()
    {
        if (!$this->is_main) {

            $invoice = InvoicePortal::whereHas('header', function (Builder $query) {
                return $query->where('Taxid', $this->header?->Irtaxid);
            })->orderByDesc('created_at')
                ->first();

            if (!is_null($invoice)) {
                switch ($this->type) {
                    case 'eslah':
                        $invoice->update(['eslah_id' => $this->id]);
                        break;
                    case 'ebtal':
                        $invoice->update(['ebtal_id' => $this->id]);
                        break;
                    case 'sales_return':
                        $invoice->update(['sales_return_id' => $this->id]);
                        break;
                }
            }
        }
    }

    public function generateTaxId()
    {
        $this->load('header');
        $moadian = ApiServiceFactory::create('moadian', $this);
        $this->header?->setTaxId($moadian->generateTaxId());
    }

    public function scopePublished(Builder $query)
    {
        return $query;
    }


    public function getStatusFaAttribute()
    {

        return optional(collect(self::$statusList)
            ->where('id', $this->getAttribute('status'))
            ->first())['name'];
    }

    public function getTypeFaAttribute()
    {

        return optional(collect(self::$typeList)
            ->where('id', $this->getAttribute('type'))
            ->first())['name'];
    }

    public function getTypeListAttribute()
    {

        return collect(self::$typeList)
            ->where('id', $this->getAttribute('type'))
            ->first();
    }

    public function getStatusListAttribute()
    {

        return collect(self::$statusList)
            ->where('id', $this->getAttribute('status'))
            ->first();
    }


    public static $intyList = [
        ['id' => 1, 'name' => 'نوع اول(برای حقوقی و حقیقی های مشمول ثبت در مالیات)'],
        ['id' => 2, 'name' => 'نوع دوم(برای حقیقی های مصرف کننده نهایی)'],
        ['id' => 3, 'name' => 'نوع سوم'],
    ];

    public static $tobList = [
        ['id' => 1, 'name' => 'حقیقی'],
        ['id' => 2, 'name' => 'حقوقی'],
        ['id' => 3, 'name' => ' مشاركت مدنی'],
        ['id' => 4, 'name' => 'اتباع غیر ایرانی'],
        ['id' => 5, 'name' => 'مصرف كننده نهایی'],
    ];

    public static $patternList = [
        ['id' => 1, 'name' => 'فروش کالا/خدمات*'],
        ['id' => 2, 'name' => 'فروش ارزی'],
        ['id' => 3, 'name' => 'فروش طلا و جواهر و پالتین'],
        ['id' => 4, 'name' => 'قرارداد پیمانکاری'],
        ['id' => 5, 'name' => 'قبوض خدماتی'],
        ['id' => 6, 'name' => 'بلیت هواپیما'],
    ];

    public static $subjectList = [
        ['id' => 1, 'name' => 'اصلی فروش*'],
        ['id' => 2, 'name' => 'اصلاحی'],
        ['id' => 3, 'name' => 'ابطالی'],
        ['id' => 4, 'name' => 'برگشت از فروش'],
    ];
    public static $subjectEnList = [
        ['id' => 1, 'name' => 'main'],
        ['id' => 2, 'name' => 'eslah'],
        ['id' => 3, 'name' => 'ebtal'],
        ['id' => 4, 'name' => 'sales_return'],
    ];

    public static $settlementMethodList = [
        ['id' => 1, 'name' => 'نقدی'],
        ['id' => 2, 'name' => 'نسیه'],
        ['id' => 3, 'name' => 'نقدی/نسیه'],
    ];

    public static $muList = [
        ['id' => '1627', 'name' => 'عدد'],

    ];

    public static $vralist = [
        ['id' => '10', 'name' => '۱۰ درصد'],
        ['id' => '9', 'name' => '۹ درصد'],

    ];

    public static $ftlist = [
        ['id' => '1', 'name' => 'داخلی'],
        ['id' => '2', 'name' => 'خارجی'],

    ];


    public function cloneInvoiceForEbtal(array $data): self
    {
        $invoicePortal = self::create([
            'serial_number' => $data['serial_number'],
            'customer_id' => $this->customer_id,
            'moadian_user_id' => $this->moadian_user_id,
            'type' => 'ebtal',
        ]);
///Ins most be 3 meaning 'ebtali'
        $invoicePortal->header()->create([
            'invoice_portal_id' => $invoicePortal->id,
            'Indatim' => $data['Indatim'],
            'Indati2m' => $data['Indatim'],
            'Inty' => $this->header?->Inty,
            'Inp' => $this->header?->Inp,
            'Ins' => 3,

            'Irtaxid' => $this->header?->Taxid,
            'Tob' => $this->header?->Tob,
            'Bid' => $this->header?->Bid,
            'Tinb' => $this->header?->Tinb,
            'Setm' => $this->header?->Setm,
            'name' => $this->header?->name,
            'Bpc' => $this->header?->Bpc,
        ]);

        $this->bodies->each(function (InvoiceBody $body) use ($invoicePortal) {
            $invoicePortal->bodies()->create([
                'Am' => $body->Am,
                'Fee' => $body->Fee,
                'Vra' => $body->Vra,
                'Dis' => $body->Dis,

                'Sstt' => $body->Sstt,
                'Sstid' => $body->Sstid,
                'Mu' => $body->Mu,
                'product_portal_id' => $body->product_portal_id,
            ]);
        });
        $this->payments->each(function (InvoicePayment $payment) use ($invoicePortal) {
            $invoicePortal->payments()->create([


                'Iinn' => $payment->Iinn,
                'Acn' => $payment->Acn,
                'Trmn' => $payment->Trmn,
                'Trn' => $payment->Trn,
                'Pcn' => $payment->Pcn,
                'Pid' => $payment->Pid,
                'Pdt' => $payment->Pdt,


                'product_portal_id' => $payment->product_portal_id,
            ]);
        });

        $this->update(['ebtal_id' => $invoicePortal->id]);
        return $invoicePortal;
    }

    public function cloneInvoiceForEslah(): self
    {
        $invoicePortal = self::create([
            'serial_number' => 0,
            'customer_id' => $this->customer_id,
            'moadian_user_id' => $this->moadian_user_id,
            'type' => 'eslah',
            'status' => 'pending_for_eslah',
        ]);
///Ins most be 2 meaning 'eslah'
        $invoicePortal->header()->create([
            'invoice_portal_id' => $invoicePortal->id,
            'Indatim' => $this->header->Indatim,
            'Indati2m' => $this->header->Indati2m,
            'Inty' => $this->header?->Inty,
            'Inp' => $this->header?->Inp,
            'Ins' => 2,

            'Irtaxid' => $this->header?->Taxid,

            'Tob' => $this->header?->Tob,
            'Bid' => $this->header?->Bid,
            'Tinb' => $this->header?->Tinb,
            'Setm' => $this->header?->Setm,
            'name' => $this->header?->name,
            'Bpc' => $this->header?->Bpc,
        ]);

        $this->bodies->each(function (InvoiceBody $body) use ($invoicePortal) {
            $invoicePortal->bodies()->create([
                'Am' => $body->Am,
                'Fee' => $body->Fee,
                'Vra' => $body->Vra,
                'Dis' => $body->Dis,

                'Sstt' => $body->Sstt,
                'Sstid' => $body->Sstid,
                'Mu' => $body->Mu,
                'product_portal_id' => $body->product_portal_id,
            ]);
        });

        $this->payments->each(function (InvoicePayment $payment) use ($invoicePortal) {
            $invoicePortal->payments()->create([


                'Iinn' => $payment->Iinn,
                'Acn' => $payment->Acn,
                'Trmn' => $payment->Trmn,
                'Trn' => $payment->Trn,
                'Pcn' => $payment->Pcn,
                'Pid' => $payment->Pid,
                'Pdt' => $payment->Pdt,


                'product_portal_id' => $payment->product_portal_id,
            ]);
        });


        $this->update(['eslah_id' => $invoicePortal->id]);
        return $invoicePortal;
    }

    public function cloneInvoiceForSalesReturn(): self
    {
        $invoicePortal = self::create([
            'serial_number' => 0,
            'customer_id' => $this->customer_id,
            'moadian_user_id' => $this->moadian_user_id,
            'type' => 'sales_return',
            'status' => 'pending_for_sales_return',
        ]);
///Ins most be 4 meaning 'eslah'
        $invoicePortal->header()->create([
            'invoice_portal_id' => $invoicePortal->id,
            'Indatim' => $this->header->Indatim,
            'Indati2m' => $this->header->Indati2m,
            'Inty' => $this->header?->Inty,
            'Inp' => $this->header?->Inp,
            'Ins' => 4,

            'Irtaxid' => $this->header?->Taxid,

            'Tob' => $this->header?->Tob,
            'Bid' => $this->header?->Bid,
            'Tinb' => $this->header?->Tinb,
            'Setm' => $this->header?->Setm,
            'name' => $this->header?->name,
            'Bpc' => $this->header?->Bpc,
        ]);

        $this->bodies->each(function (InvoiceBody $body) use ($invoicePortal) {
            $invoicePortal->bodies()->create([
                'Am' => $body->Am,
                'Fee' => $body->Fee,
                'Vra' => $body->Vra,
                'Dis' => $body->Dis,

                'Sstt' => $body->Sstt,
                'Sstid' => $body->Sstid,
                'Mu' => $body->Mu,
                'product_portal_id' => $body->product_portal_id,
            ]);
        });

        $this->payments->each(function (InvoicePayment $payment) use ($invoicePortal) {
            $invoicePortal->payments()->create([


                'Iinn' => $payment->Iinn,
                'Acn' => $payment->Acn,
                'Trmn' => $payment->Trmn,
                'Trn' => $payment->Trn,
                'Pcn' => $payment->Pcn,
                'Pid' => $payment->Pid,
                'Pdt' => $payment->Pdt,


                'product_portal_id' => $payment->product_portal_id,
            ]);
        });

        $this->update(['sales_return_id' => $invoicePortal->id]);
        return $invoicePortal;
    }

    public function firstOrCloneInvoiceForEslah()
    {
        if ($this->has_pending_eslah) {

            return $this->eslah;
        } else {

            return $this->cloneInvoiceForEslah();
        }
    }

    public function firstOrCloneInvoiceForSalesReturn()
    {
        if ($this->has_pending_sales_return) {

            return $this->salesReturn;
        } else {

            return $this->cloneInvoiceForSalesReturn();
        }
    }

    public function scopeCompleted(Builder $builder)
    {
        return $builder->where('status', 'completed');
    }


    public function items()
    {
        return $this->hasMany('App\Models\General\InvoiceBodyPortal');
    }

    public function getHasPendingEslahAttribute()
    {
        if ($this->eslah()->exists() && $this->eslah->status === 'pending_for_eslah') {

            return true;
        } else {
            return false;
        }
    }

    public function getIsMainAttribute()
    {
        return $this->type === 'main';
    }

    public function getHasPendingSalesReturnAttribute()
    {
        if ($this->salesReturn()->exists() && $this->salesReturn->status === 'pending_for_sales_return') {

            return true;
        } else {
            return false;
        }
    }

    public function getStatusHasPendingForMainAttribute()
    {
        return $this->status === 'pending_for_main';
    }

    public function getStatusHasPendingForEbtalAttribute()
    {
        return $this->status === 'pending_for_ebtal';
    }

    public function getStatusHasPendingForEslahAttribute()
    {
        return $this->status === 'pending_for_eslah';
    }

    public function getStatusHasPendingForSalesReturnAttribute()
    {
        return $this->status === 'pending_for_sales_return';
    }


    public function getStatusHasPendingForCompleteAttribute()
    {
        return $this->status_has_pending_for_ebtal || $this->status_has_pending_for_eslah || $this->status_has_pending_for_sales_return || $this->status_has_pending_for_main;
    }

    public function getItemsUriAttribute()
    {
        return route('invoice_portals.invoice_body_portals.index', ['invoice_portal' => $this->id]);
    }

    public function getItemCreateUriAttribute()
    {
        return route('invoice_portals.invoice_body_portals.create', ['invoice_portal' => $this->id]);
    }

    public function getEbtalUriAttribute()
    {
        return route('invoice_portals.ebtalInvoice', ['invoice' => $this->id]);
    }

    public function getEbtalShowUriAttribute()
    {
        return route('invoice_portals.ebtalShowInvoice', ['invoice' => $this->id]);
    }

    public function getEslahShowUriAttribute()
    {
        return route('invoice_portals.eslahShowInvoice', ['invoice' => $this->id]);
    }

    public function getSalesReturnShowUriAttribute()
    {
        return route('invoice_portals.salesReturnShowInvoice', ['invoice' => $this->id]);
    }

    public function getSendMoadianUriAttribute()
    {
        return route('invoice_portals.sendInvoice', ['invoice' => $this->id]);
    }


    public function getCustomerNameAttribute()
    {

        return $this->header?->name;
    }

    public function getMoadianUserNameAttribute()
    {

        return $this->moadianUser?->name;
    }

    public function getIndatimFaAttribute()
    {

        return $this->header?->indatim_fa;
    }

    public function getTaxIdAttribute()
    {

        return $this->header?->Taxid;
    }

    public function getTotalResFeeAttribute()
    {

        return floor(number_format($this->bodies?->sum('res_fee') ?? 0, 3, '.', ''));
    }

    public function getTotalDisAttribute()
    {

        return floor(number_format($this->bodies?->sum('Dis') ?? 0, 3, '.', ''));
    }

    public function getTotalAdisAttribute()
    {

        return floor(number_format($this->bodies?->sum('Adis') ?? 0, 3, '.', ''));
    }

    public function getTotalVamAttribute()
    {
        return floor(number_format($this->bodies?->sum('Vam') ?? 0, 3, '.', ''));
    }

    public function getTotalTsstamAttribute()
    {

        return floor(number_format($this->bodies?->sum('Tsstam') ?? 0, 3, '.', ''));
    }

    ///be
    public function getTotalResFeeBeAttribute()
    {

        return number_format(floor($this->bodies?->sum('res_fee')) ?? 0, 3, '.', ',');
    }

    public function getTotalDisBeAttribute()
    {

        return number_format(floor($this->bodies?->sum('Dis')) ?? 0, 3, '.', ',');
    }

    public function getTotalAdisBeAttribute()
    {

        return number_format(floor($this->bodies?->sum('Adis')) ?? 0, 3, '.', ',');
    }

    public function getTotalVamBeAttribute()
    {
        return number_format(floor($this->bodies?->sum('Vam')) ?? 0, 3, '.', ',');
    }

    public function getTotalTsstamBeAttribute()
    {

        return number_format(floor($this->bodies?->sum('Tsstam')) ?? 0, 3, '.', ',');
    }


    public function getCreatedAtFaAttribute()
    {
        return Jalalian::fromCarbon($this->created_at)->format('Y/m/d H:i');
    }


    public function changeToPreProcessing()
    {
        $this->update(['status' => 'preprocessing']);
    }

    public function changeToProcessing()
    {
        $this->update(['status' => 'processing']);
    }

    public function changeToSent()
    {
        $this->update(['status' => 'sent']);
    }

    public function changeToFailed()
    {
        $this->update(['status' => 'failed']);
    }

    public function changeToPendingProcessing()
    {
        $this->update(['status' => 'pending_processing']);
    }

    public function changeToPending()
    {
        $this->update(['status' => 'pending']);
    }

    public function changeToStack()
    {
        $this->update(['status' => 'stack']);
    }

    public function getMessageAttribute()
    {
        $text = '';
        if ($this->ebtal()->exists()) {

            $text = "ابطال شده " . "شماره فاکتور{$this->ebtal?->serial_number}";

        }

        if ($this->eslah()->exists()) {

            $text = $text . " اصلاح شده " . "شماره فاکتور{$this->eslah?->serial_number}";

        }

        if ($this->salesReturn()->exists()) {

            $text = $text . " برگشت از فروش شده " . " شماره فاکتور{$this->salesReturn?->serial_number}";

        }
        return $text;
    }


    public function getParentIdAttribute()
    {

        if ($this->parentEslah()->exists()) {
            return $this->parentEslah?->serial_number;
        }
        if ($this->parentEbtal()->exists()) {
            return $this->parentEbtal?->serial_number;
        }
        if ($this->parentSalesReturn()->exists()) {
            return $this->parentSalesReturn?->serial_number;
        }

        return null;
    }


    public function getShowParentUriAttribute()
    {

        if ($this->parentEslah()->exists()) {
            return $this->parentEslah?->show_uri;
        }
        if ($this->parentEbtal()->exists()) {
            return $this->parentEbtal?->show_uri;
        }
        if ($this->parentSalesReturn()->exists()) {
            return $this->parentSalesReturn?->show_uri;
        }

        return null;
    }

    public function getIsPendingAttribute()
    {
        return $this->status === 'pending';
    }

    public function getIsSentAttribute()
    {
        return $this->status === 'sent';
    }

    public function getIsStackAttribute()
    {
        return $this->status === 'stack';
    }

    public function getIsSendingAttribute()
    {
        return $this->status === 'pending' || $this->status === 'preprocessing' || $this->status === 'processing' || $this->status === 'pending_processing';
    }

    /**
     * Define an inverse one-to-one or many relationship to InvoicePortal.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function ebtal()
    {
        return $this->belongsTo(InvoicePortal::class, 'ebtal_id');
    }

    /**
     * Define an inverse one-to-one or many relationship to InvoicePortal.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function eslah()
    {
        return $this->belongsTo(InvoicePortal::class, 'eslah_id');
    }


    /**
     * Define an inverse one-to-one or many relationship to InvoicePortal.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function salesReturn()
    {
        return $this->belongsTo(InvoicePortal::class, 'sales_return_id');
    }


    /**
     * Define a one-to-one relationship InvoicePortal.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function parentEslah()
    {
        return $this->hasOne(InvoicePortal::class, 'eslah_id');
    }

    /**
     * Define a one-to-one relationship InvoicePortal.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function parentSalesReturn()
    {
        return $this->hasOne(InvoicePortal::class, 'sales_return_id');
    }

    /**
     * Define a one-to-one relationship InvoicePortal.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function parentEbtal()
    {
        return $this->hasOne(InvoicePortal::class, 'ebtal_id');
    }

    /**
     * Define an inverse one-to-one or many relationship to MoadianUser.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function moadianUser()
    {
        return $this->belongsTo(MoadianUser::class);
    }

    /**
     * Define a one-to-one relationship InvoiceHeader.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function header()
    {
        return $this->hasOne(InvoiceHeader::class);
    }

    /**
     * Define a one-to-many relationship InvoiceBody.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bodies()
    {
        return $this->hasMany(InvoiceBody::class);
    }

    /**
     * Define a one-to-many relationship to InvoiceLog.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function invoiceLogs()
    {
        return $this->hasMany(InvoiceLog::class);
    }

    /**
     * Define a one-to-many relationship to InvoicePayment.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany(InvoicePayment::class);
    }

    /**
     * Define a one-to-many relationship to InvoicePortalImport.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function imports()
    {
        return $this->hasMany(InvoicePortalImport::class);
    }
}
