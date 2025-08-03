<?php

namespace App\Models\General;

use App\Filters\Filterable;
use App\Jobs\DeleteFile;
use App\Models\Scopes\SelfAdminScope;
use App\Traits\Models\HasAdmin;
use App\Traits\Models\Uri;
use App\Traits\Models\View;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy([SelfAdminScope::class])]
class InvoicePortalImport extends Model
{
    use Uri, View, Filterable, HasAdmin;

    protected $route_name = 'invoice_portal_imports';

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (InvoicePortalImport $invoicePortalImport) {
            $invoicePortalImport->setAttribute('admin_id', auth('admin')->id());
        });

        static::created(function (InvoicePortalImport $invoicePortalImport) {

            $file = storage_path('/app' . $invoicePortalImport->file);

            (new \App\Imports\InvoicePortalBodiesImport($invoicePortalImport->invoicePortal))
                ->queue($file)
                ->chain([
                new DeleteFile($file),
            ]);

        });
    }

    /**
     * Define an inverse one-to-many relationship to InvoicePortal.
     *
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function invoicePortal()
    {
        return $this->belongsTo(InvoicePortal::class);
    }

    // {{dont_delete_this_comment}}
}
